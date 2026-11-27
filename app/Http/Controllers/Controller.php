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

    public function index(){
        if (!Auth::check()) {
            $products = DB::table('products')
            ->join('categories', 'category_id', '=', 'categories.id')
            ->select('products.*', 'categories.category_name as category_name')
            ->get();

            $categories = DB::table('categories')->get();

            return view('index', compact('products', 'categories'));
        }
        switch(Auth::user()->role){
            case 'user':
                $products = DB::table('products')
                ->join('categories', 'category_id', '=', 'categories.id')
                ->select('products.*', 'categories.category_name as category_name')
                ->get();

                $categories = DB::table('categories')->get();

                $addons = Addon::all();
                return view('index', compact('products', 'addons', 'categories'));

            case 'admin':
                return redirect()->route('admin.index');
        }
    }

    public function profile(){
        return view('user.profile');
    }

}
