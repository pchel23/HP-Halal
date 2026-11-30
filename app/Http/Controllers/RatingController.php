<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function rating()
    {
        $query = Review::join('orders', 'reviews.order_id', '=', 'orders.id')
            ->select('reviews.*');

        if (Auth::user()->point_id) {
            $query->where('orders.point_id', Auth::user()->point_id);
        }

        $averageRating = round((clone $query)->avg('reviews.evaluation') ?? 0, 1);
        $totalReviews = (clone $query)->count();

        $reviews = $query->orderByDesc('reviews.created_at')->get();

        return view('worker.rating', compact('reviews', 'averageRating', 'totalReviews'));
    }
}
