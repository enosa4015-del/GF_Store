<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Product;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{
    public function getAll()
    {
        return Order::with(['user', 'items', 'payment'])->orderBy('created_at', 'desc')->paginate(20);
    }

    public function findById($id)
    {
        return Order::with(['user', 'items.product', 'payment', 'address'])->findOrFail($id);
    }

    public function findByUser($userId)
    {
        return Order::where('user_id', $userId)
            ->with(['items', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function create(array $data)
    {
        return Order::create($data);
    }

    public function updateStatus($id, $status)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $status]);
        return $order;
    }

    public function getStatistics()
    {
        return [
            'total_sales' => Order::whereNotIn('status', ['cancelled'])->sum('total'),
            'total_orders' => Order::count(),
            'completed_orders' => Order::where('status', 'delivered')->count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed'])->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
        ];
    }

    public function getMonthlyEarnings($year = null)
    {
        $year = $year ?? now()->year;
        return Order::whereNotIn('status', ['cancelled'])
            ->whereYear('created_at', $year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();
    }

    public function getLatestOrders($limit = 10)
    {
        return Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();
    }

    public function getBestSellingProducts($limit = 10)
    {
        // aggregate product ids and total sold first to avoid ONLY_FULL_GROUP_BY issues
        $rows = DB::table('products')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select('products.id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();

        $ids = $rows->pluck('id')->all();
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');

        // attach total_sold to product models in the same order
        $result = [];
        foreach ($rows as $r) {
            if (isset($products[$r->id])) {
                $p = $products[$r->id];
                $p->total_sold = $r->total_sold;
                $result[] = $p;
            }
        }

        return collect($result);
    }
}
