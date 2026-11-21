<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
     public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'category_id', '=', 'categories.id')
            ->select('products.*', 'categories.category_name as category_name')
            ->get();
        $addons = Addon::all();

        return view('index', compact('products', 'addons'));
    }
    public function authorization(){
        return view('authorization');
    }

    public function registration(){
        return view('registration');
    }

    public function user_create(Request $request){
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

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->route('index');
    }

    public function login(Request $request){
        $valid = $request->validate([
            'email' => ['required', 'string','email'],
            'password' => ['required', 'string']
        ], [
            'required' => 'Это поле обязательно должно быть заполнено',
            'email.email' => 'Это поле принимает только название электронной почты',
        ]);

        if(Auth::attempt($valid)){
            $request->session()->regenerate();

           switch(Auth::user()->role){
    case 'user':
        return redirect()->route('index');

    case 'admin':
        return redirect()->route('admin.categories');
}

        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
