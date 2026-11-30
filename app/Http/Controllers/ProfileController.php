<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile()
    {
        $userId = Auth::id();
        $completedStatusId = DB::table('status_orders')
            ->where('status_name', 'like', '%выдан%')
            ->value('id') ?? 4;

        $currentOrder = Order::where('user_id', $userId)
            ->where('status_order_id', '!=', $completedStatusId)
            ->latest()
            ->first();

        $completedOrders = Order::where('user_id', $userId)
            ->where('status_order_id', $completedStatusId)
            ->orderByDesc('created_at')
            ->paginate(3);

        $productsImages = Product::pluck('img_product', 'id');

        return view('user.profile', compact('currentOrder', 'completedOrders', 'productsImages'));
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
