<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function profile()
    {
        $userId = Auth::id();

        $completedStatusId = DB::table('status_orders')
            ->where('status_name', '=', 'выдан')
            ->value('id') ?? 4;

        $currentOrders = Order::where('user_id', $userId)
            ->where(function ($q) {
                $q->where('delet', 0)->orWhereNull('delet');
            })
            ->where('status_order_id', '!=', $completedStatusId)
            ->latest()
            ->get();

        $completedOrders = Order::where('user_id', $userId)
            ->where(function ($q) {
                $q->where('delet', 0)->orWhereNull('delet');
            })
            ->where('status_order_id', $completedStatusId)
            ->orderByDesc('created_at')
            ->paginate(3);

        $productsImages = Product::pluck('img_product', 'id');

        return view('user.profile', compact('currentOrders', 'completedOrders', 'productsImages'));
    }

    public function edit_profile()
    {
        $user = Auth::user();
        return view('user.edit_profile', compact('user'));
    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['nullable', 'string', 'min:2', 'max:200', 'regex:/^[а-яёА-ЯЁ\s]+$/u'],
            'email' => ['required', 'string', 'email', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => [
                'nullable',
                'required_with:current_password',
                'string',
                'min:6',
                'different:current_password',
                'regex:/^[a-zA-Z0-9.,?!:;~@&*]+$/'
            ],
        ], [
            'name.min' => 'Поле имени не должно содержать меньше 2 символов',
            'name.max' => 'Поле имени не должно содержать больше 200 символов',
            'name.reqex' => 'В поле имени допустимы только буквы кириллицы и пробелы',
            'email.required' => 'Поле электронной почты обязательно для заполнения',
            'email.email' => 'Введите корректный адрес электронной почты',
            'email.unique' => 'Эта электронная почта уже занята',
            'current_password.required_with' => 'Введите текущий пароль, чтобы установить новый',
            'current_password.current_password' => 'Текущий пароль введён неверно',
            'new_password.required_with' => 'Введите новый пароль',
            'new_password.min' => 'Новый пароль должен содержать минимум 6 символов',
            'new_password.different' => 'Новый пароль не должен совпадать со старым',
            'new_password.regex' => 'В пароле допустимы только латинские буквы, цифры и символы (.,?!:;~@&*)',
        ]);

        if ($request->filled('new_password') && Hash::check($request->new_password, $user->password)) {
            return back()
                ->withErrors(['new_password' => 'Новый пароль не должен совпадать со старым'])
                ->withInput();
        }

        $user->email = $request->email;
        $user->name = $request->name;

        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('user.profile')->with('success', 'Профиль успешно обновлён!');
    }

    public function createReview(Order $order)
    {
        $this->authorize('leaveReview', $order);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.form_review', compact('order'));
    }

    public function storeReview(Request $request, Order $order)
    {
        $this->authorize('leaveReview', $order);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'evaluation' => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ], [
            'evaluation.required' => 'Пожалуйста, выберите оценку от 1 до 5 звёзд',
        ]);

        Review::create([
            'order_id'   => $order->id,
            'evaluation' => $validated['evaluation'],
            'comment'    => $validated['comment'] ?? null,
        ]);

        return redirect()->route('user.profile')->with('success', 'Спасибо за ваш отзыв!');
    }
}
