<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    //Возможность оставить отзыв на свой заказ
    public function leaveReview(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status_order_id >= 4;
    }

    //Работа со статусом заказа
    public function updateStatus(User $user, Order $order): bool
    {
        $role = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

        if ($role === 'employee') {
            return is_null($user->point_id) || $user->point_id === $order->point_id;
        }

        return false;
    }
}
