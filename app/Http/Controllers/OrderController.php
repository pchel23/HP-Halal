<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Addon;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Point;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function workerOrders()
    {
        $orders = Order::where('orders.delet', 0)
            ->join('status_orders', 'orders.status_order_id', '=', 'status_orders.id')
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

        $pointExists = Point::where('id', $pointId)
            ->where('delet', 0)
            ->exists();

        if (!$pointExists) {
            return redirect()->back()->with('error', 'Выбранная точка выдачи недоступна. Пожалуйста, выберите другую.');
        }

        if ($request->filled('point_id') && Auth::user()->point_id != $pointId) {
            User::where('id', Auth::id())->update(['point_id' => $pointId]);
        }

        $carts = Cart::where('carts.user_id', Auth::id())
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.delet', 0)
            ->where('categories.delet', 0)
            ->select('carts.*', 'products.name_product', 'products.price')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Корзина пуста или выбранные товары больше не доступны');
        }

        $allAddonIds = $carts->pluck('addons')
            ->flatten()
            ->filter()
            ->unique()
            ->values();

        $activeAddonIds = Addon::whereIn('id', $allAddonIds)
            ->where('delet', 0)
            ->pluck('id')
            ->all();

        $orderItems = [];
        $totalOrderPrice = 0;

        foreach ($carts as $cart) {
            $rawAddons = is_array($cart->addons) ? $cart->addons : [];
            $validAddons = array_values(array_intersect($rawAddons, $activeAddonIds));

            $singlePrice = $cart->price + (count($validAddons) * 40);
            $itemTotal = $singlePrice * $cart->amount;

            $totalOrderPrice += $itemTotal;

            $orderItems[] = [
                'product_id' => $cart->product_id,
                'name_product' => $cart->name_product,
                'addons' => $validAddons,
                'amount' => $cart->amount,
                'single_price' => $singlePrice,
                'total_price' => $itemTotal,
            ];
        }

        Order::create([
            'point_id' => $pointId,
            'status_order_id' => 1,
            'user_id' => Auth::id(),
            'items' => $orderItems,
            'total_price' => $totalOrderPrice,
            'delet' => 0,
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
