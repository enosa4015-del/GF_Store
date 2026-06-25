<?php
namespace App\Http\Services;

use App\Models\Order;
use App\Models\ProductionOrder;
use App\Repositories\Contracts\ProductionOrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    protected $productionRepo;
    protected $notificationService;

    public function __construct(
        ProductionOrderRepositoryInterface $productionRepo,
        FactoryNotificationService $notificationService
    ) {
        $this->productionRepo = $productionRepo;
        $this->notificationService = $notificationService;
    }

    public function createProductionOrders(Order $order, $adminId = null)
    {
        return DB::transaction(function () use ($order, $adminId) {
            $productions = [];

            foreach ($order->items as $item) {
                $production = $this->productionRepo->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'status' => 'pending',
                    'estimated_minutes' => null,
                    'created_by' => $adminId,
                ]);

                $productions[] = $production;
            }

            $order->update([
                'order_type' => 'custom',
                'status' => 'pending',
            ]);

            Order::where('id', $order->id)->first()->statusHistories()->create([
                'from_status' => null,
                'to_status' => 'pending',
                'notes' => 'تم تحويل الطلب إلى التصنيع',
                'changed_by' => $adminId,
            ]);

            $this->notificationService->notifyAdmins(
                'new_production',
                "طلب تصنيع جديد #{$order->order_number}",
                route('admin.factory.orders.show', $order->id)
            );

            return $productions;
        });
    }

    public function updateProductionStatus($id, $status, $notes = null, $changedBy = null)
    {
        $production = $this->productionRepo->findById($id);
        $oldStatus = $production->status;

        $updated = $this->productionRepo->updateStatus($id, $status, $notes, $changedBy);

        $this->notificationService->notifyProductionStatusChange($production, $oldStatus, $status);

        // If ready, notify delivery
        if ($status === 'ready') {
            $this->notificationService->notifyOrderReadyForDelivery($production->order);
        }

        return $updated;
    }

    public function getFactoryDashboardData()
    {
        return $this->productionRepo->getDashboardData();
    }

    public function checkLateProductions()
    {
        $productions = ProductionOrder::whereNotIn('status', ['completed', 'cancelled'])
            ->whereNotNull('estimated_minutes')
            ->where('is_late', false)
            ->get();

        $lateCount = 0;
        foreach ($productions as $production) {
            $start = $production->started_at ?? $production->created_at;
            $elapsed = now()->diffInMinutes($start);
            if ($elapsed > $production->estimated_minutes) {
                $production->update(['is_late' => true]);
                $lateCount++;
            }
        }

        return $lateCount;
    }
}
