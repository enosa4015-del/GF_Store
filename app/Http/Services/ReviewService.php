<?php
namespace App\Http\Services;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    public function canReview($userId, $productId)
    {
        $hasPurchased = Order::where('user_id', $userId)
            ->where('status', 'delivered')
            ->whereHas('items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })
            ->exists();

        if (!$hasPurchased) {
            return false;
        }

        $alreadyReviewed = Review::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();

        return !$alreadyReviewed;
    }

    public function getPurchasedOrdersForReview($userId)
    {
        return Order::where('user_id', $userId)
            ->where('status', 'delivered')
            ->with(['items.product'])
            ->get();
    }

    public function createReview($userId, $data)
    {
        $order = Order::where('id', $data['order_id'])
            ->where('user_id', $userId)
            ->where('status', 'delivered')
            ->firstOrFail();

        $orderHasProduct = $order->items()->where('product_id', $data['product_id'])->exists();
        if (!$orderHasProduct) {
            throw new \Exception('المنتج غير موجود في هذا الطلب');
        }

        $existing = Review::where('user_id', $userId)
            ->where('product_id', $data['product_id'])
            ->where('order_id', $data['order_id'])
            ->exists();

        if ($existing) {
            throw new \Exception('لقد قمت بتقييم هذا المنتج مسبقاً');
        }

        return Review::create([
            'user_id' => $userId,
            'product_id' => $data['product_id'],
            'order_id' => $data['order_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => false,
        ]);
    }

    public function getProductReviews($productId)
    {
        return Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getPendingReviews()
    {
        return Review::where('is_approved', false)
            ->with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);
        return $review;
    }
}
