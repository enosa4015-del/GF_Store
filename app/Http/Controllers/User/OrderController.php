<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Services\OrderService;
use App\Http\Services\ReviewService;

class OrderController extends Controller
{
    protected $orderService;
    protected $reviewService;

    public function __construct(OrderService $orderService, ReviewService $reviewService)
    {
        $this->orderService = $orderService;
        $this->reviewService = $reviewService;
    }

    public function index()
    {
        $orders = $this->orderService->getUserOrders(auth()->id());
        return view('user.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = $this->orderService->getOrderDetail($id);
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $reviews = $order->reviews()->with('user')->get();
        return view('user.order-detail', compact('order', 'reviews'));
    }

    public function cancel($id)
    {
        try {
            $this->orderService->cancelOrder($id, auth()->id());
            return back()->with('success', 'تم إلغاء الطلب بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
