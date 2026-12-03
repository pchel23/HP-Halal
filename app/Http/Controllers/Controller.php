<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            $roleValue = $role instanceof \BackedEnum ? $role->value : $role;

            if ($roleValue === 'admin') {
                return redirect()->route('admin.index');
            }

            if (in_array($roleValue, ['worker', 'employee'], true)) {
                return redirect()->route('worker.orders');
            }
        }

        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.delet', 0)
            ->where('categories.delet', 0)
            ->select('products.*', 'categories.category_name as category_name')
            ->get();

        $categories = DB::table('categories')
            ->where('delet', 0)
            ->get();

        if (!Auth::check()) {
            return view('index', compact('products', 'categories'));
        }

        $addons = Addon::where('delet', 0)->get();

        return view('index', compact('products', 'addons', 'categories'));
    }

    public function profile()
    {
        return view('user.profile');
    }
}
