<?php
namespace App\Http\Controllers\Admin\Factory;

use App\Http\Controllers\Controller;
use App\Http\Services\ProductionService;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductionOrder;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $orderRepo;
    protected $productionService;

    public function __construct(OrderRepositoryInterface $orderRepo, ProductionService $productionService)
    {
        $this->orderRepo = $orderRepo;
        $this->productionService = $productionService;
    }

    public function index(Request $request)
    {
        $query = Order::customOrders()->with(['user', 'items', 'productionOrders', 'assignedAdmin']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$request->search}%"));
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.factory.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::customOrders()
            ->with([
                'user', 'items.product', 'payment', 'address',
                'productionOrders.product', 'productionOrders.statusLogs.changedBy',
                'statusHistories.changedBy', 'assignedAdmin'
            ])
            ->findOrFail($id);

        $admins = \App\Models\Admin::where('is_active', true)->whereIn('role', ['factory_manager', 'super_admin'])->get();

        return view('admin.factory.orders.show', compact('order', 'admins'));
    }

    public function convertToFactory(Request $request, $id)
    {
        $request->validate([
            'estimated_prep_time' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($id);

        DB::transaction(function () use ($order, $request) {
            $order->update([
                'order_type' => 'custom',
                'estimated_prep_time' => $request->estimated_prep_time,
                'notes' => $request->notes ? ($order->notes ? $order->notes . "\n" : '') . $request->notes : $order->notes,
                'status' => 'pending',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $order->getOriginal('status'),
                'to_status' => 'pending',
                'notes' => 'تم تحويل الطلب إلى طلب تصنيع',
                'changed_by' => auth('admin')->id(),
            ]);

            foreach ($order->items as $item) {
                ProductionOrder::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'status' => 'pending',
                    'estimated_minutes' => $request->estimated_prep_time,
                    'created_by' => auth('admin')->id(),
                ]);
            }
        });

        return redirect()->route('admin.factory.orders.show', $order->id)
            ->with('success', 'تم تحويل الطلب إلى التصنيع بنجاح');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,in_production,ready,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;

        $order->update(['status' => $request->status]);

        if ($request->status === 'in_production' && !$order->prep_started_at) {
            $order->update(['prep_started_at' => now()]);
        }
        if (in_array($request->status, ['completed', 'shipped']) && !$order->prep_completed_at) {
            $order->update(['prep_completed_at' => now()]);
        }

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'from_status' => $oldStatus,
            'to_status' => $request->status,
            'notes' => $request->notes,
            'changed_by' => auth('admin')->id(),
        ]);

        // Sync production order statuses
        if ($request->status === 'approved') {
            ProductionOrder::where('order_id', $order->id)
                ->where('status', 'pending')
                ->update(['status' => 'approved', 'updated_by' => auth('admin')->id()]);
        }

        if ($request->status === 'cancelled') {
            ProductionOrder::where('order_id', $order->id)
                ->whereNotIn('status', ['completed'])
                ->update(['status' => 'cancelled', 'updated_by' => auth('admin')->id()]);
        }

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    public function assignAdmin(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'nullable|exists:admins,id',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['assigned_to' => $request->assigned_to]);

        return back()->with('success', 'تم تعيين المسؤول عن الطلب');
    }
}
