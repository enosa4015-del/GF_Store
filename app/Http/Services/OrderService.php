<?php
namespace App\Http\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $orderRepo;

    public function __construct(OrderRepositoryInterface $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function createOrder($user, array $data, $cartItems)
    {
        return DB::transaction(function () use ($user, $data, $cartItems) {
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });

            $shipping = $data['shipping_cost'] ?? 0;
            $discount = $data['discount'] ?? 0;
            $total = $subtotal + $shipping - $discount;

            $orderNumber = 'ORD-' . strtoupper(uniqid());

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'discount' => $discount,
                'total' => max(0, $total),
                'notes' => $data['notes'] ?? null,
                'address_id' => $data['address_id'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->quantity * $item->unit_price,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'status' => $data['payment_method'] === 'cod' ? 'pending' : 'completed',
                'amount' => $total,
                'transaction_id' => $data['transaction_id'] ?? null,
            ]);

            $cart = $user->cart;
            if ($cart) {
                $cart->items()->delete();
            }

            return $order->load(['items', 'payment']);
        });
    }

    public function getUserOrders($userId)
    {
        return $this->orderRepo->findByUser($userId);
    }

    public function getOrderDetail($id)
    {
        return $this->orderRepo->findById($id);
    }

    public function cancelOrder($id, $userId)
    {
        $order = Order::where('id', $id)->where('user_id', $userId)->firstOrFail();
        if (in_array($order->status, ['pending', 'confirmed'])) {
            $order->update(['status' => 'cancelled']);
            return $order;
        }
        throw new \Exception('لا يمكن إلغاء الطلب في هذه المرحلة');
    }
}
