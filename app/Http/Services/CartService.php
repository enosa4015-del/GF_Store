<?php
namespace App\Http\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart($user = null)
    {
        if ($user) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        } else {
            $sessionId = Session::getId();
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        }
        return $cart->load('items.product');
    }

    public function addItem($productId, $quantity = 1, $user = null)
    {
        $product = Product::findOrFail($productId);
        $cart = $this->getCart($user);
        
        $existingItem = $cart->items()->where('product_id', $productId)->first();
        
        if ($existingItem) {
            $existingItem->update([
                'quantity' => $existingItem->quantity + $quantity,
                'unit_price' => $product->effective_price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $product->effective_price,
            ]);
        }
        
        return $cart->fresh()->load('items.product');
    }

    public function updateQuantity($itemId, $quantity)
    {
        $item = CartItem::findOrFail($itemId);
        $item->update(['quantity' => max(1, $quantity)]);
        return $item->cart->load('items.product');
    }

    public function removeItem($itemId)
    {
        $item = CartItem::findOrFail($itemId);
        $cart = $item->cart;
        $item->delete();
        return $cart->load('items.product');
    }

    public function clearCart($user = null)
    {
        $cart = $this->getCart($user);
        $cart->items()->delete();
        return $cart;
    }

    public function getCartCount($user = null)
    {
        $cart = $this->getCart($user);
        return $cart->items->sum('quantity');
    }
}
