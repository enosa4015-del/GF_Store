<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\Order;

class OrderPolicy
{
    public function view(User|Admin $user, Order $order)
    {
        if ($user instanceof Admin) return true;
        return $user->id === $order->user_id;
    }

    public function create(User $user)
    {
        return true;
    }

    public function updateStatus(Admin $admin, Order $order)
    {
        return true;
    }

    public function cancel(User $user, Order $order)
    {
        return $user->id === $order->user_id && in_array($order->status, ['pending', 'confirmed']);
    }
}
