<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'point_id' => 'required|integer|exists:points,id',
        ]);

        $carts = Cart::where('carts.user_id', Auth::id())
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->select('carts.*', 'products.name_product', 'products.price')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Корзина пуста');
        }

        $orderItems = [];
        $totalOrderPrice = 0;

        foreach ($carts as $cart) {
            $addonsCount = is_array($cart->addons) ? count($cart->addons) : 0;
            $singlePrice = $cart->price + ($addonsCount * 40);
            $itemTotal = $singlePrice * $cart->amount;

            $totalOrderPrice += $itemTotal;

            $orderItems[] = [
                'product_id'   => $cart->product_id,
                'name_product' => $cart->name_product,
                'addons'       => $cart->addons ?? [],
                'amount'       => $cart->amount,
                'single_price' => $singlePrice,
                'total_price'  => $itemTotal,
            ];
        }


        Order::create([
            'point_id' => $data['point_id'],
            'status_order_id' => 1,
            'user_id' => Auth::id(),
            'items' => $orderItems,
            'total_price' => $totalOrderPrice,
        ]);

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('user.profile')->with('success', 'Заказ успешно оформлен!');
    }
}
