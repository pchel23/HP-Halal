<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Addon;
use App\Models\Cart;
use App\Models\Point;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function add_cart(Request $request)
    {
        $data = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('delet', 0),
            ],
            'addons' => 'nullable|array',
            'addons.*' => [
                'integer',
                Rule::exists('addons', 'id')->where('delet', 0),
            ],
        ]);

        $addons = $data['addons'] ?? [];
        sort($addons);

        $existingItems = Cart::where('user_id', Auth::id())
            ->where('product_id', $data['product_id'])
            ->get();

        $matchedItem = $existingItems->first(function ($item) use ($addons) {
            $itemAddons = $item->addons ?? [];
            sort($itemAddons);
            return $itemAddons === $addons;
        });

        if ($matchedItem) {
            $matchedItem->increment('amount');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $data['product_id'],
                'addons' => $addons,
                'amount' => 1,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function cart()
    {
        $carts = Cart::where('carts.user_id', Auth::id())
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.delet', 0)
            ->where('categories.delet', 0)
            ->select(
                'carts.*',
                'products.name_product',
                'products.price',
                'products.img_product',
                'products.description'
            )
            ->get();

        $allAddonIds = $carts->pluck('addons')
            ->flatten()
            ->filter()
            ->unique()
            ->values();

        $addonsMap = Addon::whereIn('id', $allAddonIds)
            ->where('delet', 0)
            ->get()
            ->keyBy('id');

        foreach ($carts as $cart) {
            $addonIds = $cart->addons ?? [];

            $cart->addons_list = collect($addonIds)
                ->map(fn($id) => $addonsMap->get($id))
                ->filter();

            $cart->single_price = $cart->price + ($cart->addons_list->count() * 40);
            $cart->total_price = $cart->single_price * $cart->amount;
        }

        $totalCartPrice = $carts->sum('total_price');

        $points = Point::where('delet', 0)->get();

        if (Auth::user()->role === Role::EMPLOYEE) {
            return view('worker.cart_empl', compact('carts', 'totalCartPrice', 'points'));
        }

        return view('user.cart-user', compact('carts', 'totalCartPrice', 'points'));
    }

    public function updateAmount(Request $request)
    {
        $data = $request->validate([
            'cart_id' => 'required|integer',
            'action'  => 'required|in:plus,minus',
        ]);

        $cart = Cart::where('carts.id', $data['cart_id'])
            ->where('carts.user_id', Auth::id())
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->where('products.delet', 0)
            ->select('carts.*')
            ->firstOrFail();

        if ($data['action'] === 'plus') {
            $cart->increment('amount');
        } elseif ($data['action'] === 'minus') {
            if ($cart->amount > 1) {
                $cart->decrement('amount');
            } else {
                $cart->delete();
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function deleteItem(Request $request)
    {
        $data = $request->validate([
            'cart_id' => 'required|integer',
        ]);

        Cart::where('id', $data['cart_id'])
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json(['status' => 'ok']);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'point_id' => [
                'required',
                'integer',
                Rule::exists('points', 'id')->where('delet', 0),
            ],
        ]);

        User::where('id', Auth::id())
            ->update(['point_id' => $validated['point_id']]);

        if (Auth::user()->role === Role::EMPLOYEE) {
            return redirect()->route('worker.cart_empl')->with('success', 'Точка выдачи успешно выбрана.');
        }

        return redirect()->route('user.cart')->with('success', 'Точка выдачи успешно выбрана.');
    }
}

