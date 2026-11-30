<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Addon;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function workerOrders()
    {
        $orders = Order::join('status_orders', 'orders.status_order_id', '=', 'status_orders.id')
            ->select('orders.*', 'status_orders.status_name as status_name')
            ->orderByDesc('orders.created_at')
            ->get();

        $addonsMap = Addon::pluck('name_addon', 'id');
        $statuses = DB::table('status_orders')->pluck('status_name', 'id');

        return view('worker.orders', compact('orders', 'addonsMap', 'statuses'));
    }


    public function create(Request $request)
    {
        $pointId = $request->input('point_id') ?? Auth::user()->point_id;

        if (!$pointId) {
            return redirect()->back()->with('error', 'Пожалуйста, выберите точку выдачи');
        }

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
            'point_id'        => $pointId,
            'status_order_id' => 1,
            'user_id'         => Auth::id(),
            'items'           => $orderItems,
            'total_price'     => $totalOrderPrice,
        ]);

        Cart::where('user_id', Auth::id())->delete();

        if (Auth::user()->role === Role::EMPLOYEE) {
            return redirect()->route('worker.orders')->with('success', 'Заказ успешно оформлен!');
        }

        return redirect()->route('user.profile')->with('success', 'Заказ успешно оформлен!');
    }
    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('updateStatus', $order);
        
        $validated = $request->validate([
            'status_order_id' => 'required|integer|exists:status_orders,id',
        ]);

        if ($validated['status_order_id'] < $order->status_order_id) {
            return back()->with('error', 'Нельзя вернуть статус заказа назад!');
        }

        $order->update([
            'status_order_id' => $validated['status_order_id'],
        ]);

        return back()->with('success', "Статус заказа № {$order->id} обновлён!");
    }
}
