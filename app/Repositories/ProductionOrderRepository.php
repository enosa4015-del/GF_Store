<?php
namespace App\Repositories;

use App\Models\Order;
use App\Models\ProductionOrder;
use App\Models\ProductionStatusLog;
use App\Models\OrderStatusHistory;
use App\Repositories\Contracts\ProductionOrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ProductionOrderRepository implements ProductionOrderRepositoryInterface
{
    public function getAll()
    {
        return ProductionOrder::with(['order.user', 'product', 'order.items'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    public function findById($id)
    {
        return ProductionOrder::with([
            'order.user', 'order.items.product', 'order.address',
            'product', 'statusLogs.changedBy', 'creator'
        ])->findOrFail($id);
    }

    public function findByOrder($orderId)
    {
        return ProductionOrder::with(['product', 'statusLogs'])
            ->where('order_id', $orderId)
            ->get();
    }

    public function findByStatus($status)
    {
        return ProductionOrder::with(['order.user', 'product'])
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    public function create(array $data)
    {
        $production = ProductionOrder::create($data);

        // Log initial status
        ProductionStatusLog::create([
            'production_order_id' => $production->id,
            'from_status' => null,
            'to_status' => $production->status,
            'notes' => 'تم إنشاء أمر التصنيع',
            'changed_by' => $data['created_by'] ?? null,
        ]);

        return $production->fresh()->load(['product', 'order.user']);
    }

    public function updateStatus($id, $status, $notes = null, $changedBy = null)
    {
        $production = ProductionOrder::findOrFail($id);
        $oldStatus = $production->status;

        $updateData = ['status' => $status, 'updated_by' => $changedBy];

        if ($status === 'in_production' && !$production->started_at) {
            $updateData['started_at'] = now();
        }
        if (in_array($status, ['completed', 'ready']) && !$production->completed_at) {
            $updateData['completed_at'] = now();
        }

        $production->update($updateData);

        ProductionStatusLog::create([
            'production_order_id' => $production->id,
            'from_status' => $oldStatus,
            'to_status' => $status,
            'notes' => $notes,
            'changed_by' => $changedBy,
        ]);

        // Update parent order status if all production items completed
        $this->syncParentOrderStatus($production->order_id);

        return $production->fresh()->load(['product', 'order.user', 'statusLogs']);
    }

    protected function syncParentOrderStatus($orderId)
    {
        $order = Order::with('productionOrders')->find($orderId);
        if (!$order) return;

        $allCompleted = $order->productionOrders->every(fn($p) => in_array($p->status, ['completed', 'cancelled']));
        $inProduction = $order->productionOrders->contains(fn($p) => $p->status === 'in_production');
        $anyReady = $order->productionOrders->contains(fn($p) => $p->status === 'ready');

        if ($allCompleted && $order->status !== 'completed') {
            $order->update(['status' => 'completed', 'prep_completed_at' => now()]);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $order->getOriginal('status'),
                'to_status' => 'completed',
                'notes' => 'اكتمل تصنيع جميع المنتجات',
            ]);
        } elseif ($anyReady && $order->status === 'in_production') {
            $order->update(['status' => 'ready']);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => 'in_production',
                'to_status' => 'ready',
                'notes' => 'منتج واحد على الأقل جاهز',
            ]);
        }
    }

    public function getInProduction()
    {
        return ProductionOrder::with(['order.user', 'product'])
            ->where('status', 'in_production')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getReady()
    {
        return ProductionOrder::with(['order.user', 'product'])
            ->where('status', 'ready')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getLate()
    {
        return ProductionOrder::with(['order.user', 'product'])
            ->where('is_late', true)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getStatistics()
    {
        return [
            'in_production' => ProductionOrder::where('status', 'in_production')->count(),
            'pending' => ProductionOrder::where('status', 'pending')->count(),
            'ready' => ProductionOrder::where('status', 'ready')->count(),
            'completed_today' => ProductionOrder::where('status', 'completed')
                ->whereDate('completed_at', today())->count(),
            'late' => ProductionOrder::where('is_late', true)
                ->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'total_produced' => ProductionOrder::where('status', 'completed')->count(),
        ];
    }

    public function getDashboardData()
    {
        $statistics = $this->getStatistics();
        $statistics['avg_prep_time'] = $this->getAveragePrepTime();
        $statistics['most_produced'] = $this->getMostProducedProducts(5);
        $statistics['daily_stats'] = $this->getDailyStats();
        $statistics['monthly_stats'] = $this->getMonthlyStats();

        return $statistics;
    }

    public function getMostProducedProducts($limit = 10)
    {
        return ProductionOrder::select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('COUNT(*) as total_orders')
            )
            ->where('status', 'completed')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take($limit)
            ->get()
            ->load('product');
    }

    public function getDailyStats($date = null)
    {
        $date = $date ?? today();
        return [
            'completed' => ProductionOrder::where('status', 'completed')
                ->whereDate('completed_at', $date)->count(),
            'in_production' => ProductionOrder::where('status', 'in_production')
                ->whereDate('created_at', $date)->count(),
            'new_orders' => ProductionOrder::whereDate('created_at', $date)->count(),
        ];
    }

    public function getMonthlyStats($year = null, $month = null)
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        return [
            'total_completed' => ProductionOrder::where('status', 'completed')
                ->whereYear('completed_at', $year)
                ->whereMonth('completed_at', $month)->count(),
            'total_created' => ProductionOrder::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)->count(),
            'avg_time' => ProductionOrder::where('status', 'completed')
                ->whereYear('completed_at', $year)
                ->whereMonth('completed_at', $month)
                ->whereNotNull('started_at')
                ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, started_at, completed_at)) as avg_minutes')
                ->value('avg_minutes') ?? 0,
        ];
    }

    public function getAveragePrepTime()
    {
        return ProductionOrder::where('status', 'completed')
            ->whereNotNull('started_at')
            ->whereNotNull('completed_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, started_at, completed_at)) as avg_minutes')
            ->value('avg_minutes') ?? 0;
    }
}
