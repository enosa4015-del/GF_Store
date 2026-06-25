<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Admin;

class ProductPolicy
{
    public function viewAny(User|Admin $user)
    {
        return true;
    }

    public function view(User|Admin $user, $product)
    {
        return true;
    }

    public function create(User|Admin $user)
    {
        return $user instanceof Admin;
    }

    public function update(User|Admin $user, $product)
    {
        return $user instanceof Admin;
    }

    public function delete(User|Admin $user, $product)
    {
        return $user instanceof Admin && $user->role === 'super_admin';
    }
}
