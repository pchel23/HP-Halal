<?php

namespace App\Http\Controllers;

use App\Mail\VerificationCodeMail;
use App\Models\Addon;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.delet', 0)
            ->where('categories.delet', 0)
            ->select('products.*', 'categories.category_name as category_name')
            ->get();

        $addons = Addon::where('delet', 0)->get();

        $categories = DB::table('categories')
            ->where('delet', 0)
            ->get();

        return view('index', compact('products', 'addons', 'categories'));
    }

    public function authorization()
    {
        return view('authorization');
    }

    public function registration()
    {
        return view('registration');
    }

    public function user_create(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'max:50', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'max:60', 'confirmed', 'regex:/^[0-9a-zA-Z\.\,\?\!\~\@\&\*\;\:]+$/']
        ], [
            'required' => 'Это поле обязательно должно быть заполнено',
            'password.confirmed' => 'Пароли не совпадают',
            'email.email' => 'Это поле принимает только название электронной почты',
            'email.unique' => 'Эта почта уже занята',
            'email.max' => 'Поле электронной почты не может быть больше 50 символов',
            'password.max' => 'Поле пароля не может быть больше 60 символов',
            'password.min' => 'Поле пароля не может быть меньше 8 символов',
            'regex' => 'В пароле допустимо: латинские буквы, числа и символы (.,?!:;~@&*)'
        ]);

        $code = (string) random_int(10000, 99999);

        session([
            'pending_verification' => [
                'type' => 'registration',
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
            ]
        ]);

        Mail::to($request->email)->send(new VerificationCodeMail($code));

        return redirect()->route('verify.form');
    }

    public function login(Request $request)
    {
        $valid = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string']
        ], [
            'required' => 'Это поле обязательно должно быть заполнено',
            'email.email' => 'Это поле принимает только название электронной почты',
        ]);

        if (Auth::attempt($valid)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            $roleValue = $role instanceof \BackedEnum ? $role->value : $role;

            switch ($roleValue) {
                case 'admin':
                    return redirect()->route('admin.categories');

                case 'worker':
                case 'employee':
                    return redirect()->route('worker.orders');

                case 'user':
                default:
                    return redirect()->route('index');
            }
        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }

    public function edit_profile()
    {
        $profile_edit = Auth::user();
        return view('user.form_edit_profile', compact('profile_edit'));
    }

    public function update_profile(Request $request)
    {
        $profile_edit = Auth::user();
        $request->validate([
            'email' => [
                'nullable',
                'string',
                'max:50',
                'email',
                Rule::unique('users')->ignore($profile_edit->id)
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:60',
                'confirmed',
                'regex:/^[0-9a-zA-Z\.\,\?\!\~\@\&\*\;\:]+$/',
                function ($attribute, $value, $fail) use ($profile_edit) {
                    if (Hash::check($value, $profile_edit->password)) {
                        $fail('Новый пароль не должен совпадать со старым');
                    }
                },
            ]
        ], [
            'password.confirmed' => 'Пароли не совпадают',
            'email.email' => 'Это поле принимает только название электронной почты',
            'email.unique' => 'Эта почта уже занята',
            'email.max' => 'Поле электронной почты не может быть больше 50 символов',
            'password.max' => 'Поле пароля не может быть больше 60 символов',
            'password.min' => 'Поле пароля не может быть меньше 8 символов',
            'regex' => 'В пароле допустимо: латинские буквы, числа и символы (.,?!:;~@&*)'
        ]);

        $data = [];
        if ($request->filled('email') && $request->email !== $profile_edit->email) {
            $data['email'] = $request->email;
        }
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if (empty($data)) {
            return redirect()->route('user.profile');
        }

        $targetEmail = $data['email'] ?? $profile_edit->email;
        $code = (string) random_int(10000, 99999);

        session([
            'pending_verification' => [
                'type' => 'profile_update',
                'user_id' => $profile_edit->id,
                'email' => $targetEmail,
                'update_data' => $data,
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
            ]
        ]);

        Mail::to($targetEmail)->send(new VerificationCodeMail($code));

        return redirect()->route('verify.form');
    }

    public function showVerifyForm()
    {
        if (!session()->has('pending_verification')) {
            return redirect()->route('index');
        }

        return view('accept-email');
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:5'],
        ], [
            'code.required' => 'Введите код из письма',
            'code.digits' => 'Код должен состоять из 5 цифр',
        ]);

        $pending = session('pending_verification');

        if (!$pending) {
            return redirect()->route('index');
        }

        if (now()->greaterThan($pending['expires_at'])) {
            session()->forget('pending_verification');
            $redirectRoute = ($pending['type'] ?? '') === 'profile_update' ? 'user.profile' : 'authorization';
            return redirect()->route($redirectRoute)->withErrors(['email' => 'Срок действия кода истёк. Попробуйте снова.']);
        }

        if ($request->code !== $pending['code']) {
            return back()->withErrors(['code' => 'Неверный код подтверждения. Проверьте письмо.']);
        }

        if (($pending['type'] ?? '') === 'profile_update') {
            $user = User::findOrFail($pending['user_id']);
            $updateData = $pending['update_data'];
            if (isset($updateData['email'])) {
                $updateData['email_verified_at'] = now();
            }
            $user->update($updateData);

            session()->forget('pending_verification');
            return redirect()->route('user.profile')->with('success', 'Профиль успешно обновлен!');
        }

        $user = User::create([
            'email' => $pending['email'],
            'password' => $pending['password'],
            'email_verified_at' => now(),
        ]);

        session()->forget('pending_verification');
        Auth::login($user);

        return redirect()->route('index');
    }

    public function resendCode()
    {
        $pending = session('pending_verification');
        if (!$pending) {
            return redirect()->route('index');
        }

        $newCode = (string) random_int(10000, 99999);
        $pending['code'] = $newCode;
        $pending['expires_at'] = now()->addMinutes(10);
        session(['pending_verification' => $pending]);

        Mail::to($pending['email'])->send(new VerificationCodeMail($newCode));
        return back()->with('success', 'Новый код отправлен на вашу почту.');
    }

    public function workerMenu()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.delet', 0)
            ->where('categories.delet', 0)
            ->select('products.*', 'categories.category_name as category_name')
            ->get();

        $addons = Addon::where('delet', 0)->get();

        $categories = DB::table('categories')
            ->where('delet', 0)
            ->get();

        return view('worker.menu', compact('products', 'addons', 'categories'));
    }
}
