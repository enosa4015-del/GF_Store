<?php
namespace App\Http\Controllers\Admin\Factory;

use App\Http\Controllers\Controller;
use App\Http\Services\ProductionService;
use App\Models\ProductionOrder;
use App\Models\ProductionStatusLog;
use App\Repositories\Contracts\ProductionOrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionOrderController extends Controller
{
    protected $productionRepo;
    protected $productionService;

    public function __construct(
        ProductionOrderRepositoryInterface $productionRepo,
        ProductionService $productionService
    ) {
        $this->productionRepo = $productionRepo;
        $this->productionService = $productionService;
    }

    public function index(Request $request)
    {
        $query = ProductionOrder::with(['order.user', 'product', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('order', fn($q) => $q->where('order_number', 'like', "%{$request->search}%"))
                  ->orWhereHas('product', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        $productions = $query->orderBy('created_at', 'desc')->paginate(20);
        $statusCounts = [
            'all' => ProductionOrder::count(),
            'pending' => ProductionOrder::where('status', 'pending')->count(),
            'in_production' => ProductionOrder::where('status', 'in_production')->count(),
            'ready' => ProductionOrder::where('status', 'ready')->count(),
            'completed' => ProductionOrder::where('status', 'completed')->count(),
            'late' => ProductionOrder::where('is_late', true)->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ];

        return view('admin.factory.production.index', compact('productions', 'statusCounts'));
    }

    public function show($id)
    {
        $production = $this->productionRepo->findById($id);
        return view('admin.factory.production.show', compact('production'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,in_production,ready,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->productionService->updateProductionStatus(
            $id,
            $request->status,
            $request->notes,
            auth('admin')->id()
        );

        return back()->with('success', 'تم تحديث حالة التصنيع بنجاح');
    }

    public function updateNotes(Request $request, $id)
    {
        $request->validate([
            'production_notes' => 'nullable|string|max:2000',
            'admin_notes' => 'nullable|string|max:2000',
            'estimated_minutes' => 'nullable|integer|min:1',
        ]);

        $production = ProductionOrder::findOrFail($id);
        $production->update([
            'production_notes' => $request->production_notes ?? $production->production_notes,
            'admin_notes' => $request->admin_notes ?? $production->admin_notes,
            'estimated_minutes' => $request->estimated_minutes ?? $production->estimated_minutes,
            'updated_by' => auth('admin')->id(),
        ]);

        return back()->with('success', 'تم تحديث الملاحظات بنجاح');
    }

    public function uploadAttachments(Request $request, $id)
    {
        $request->validate([
            'attachments' => 'required|array',
            'attachments.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $production = ProductionOrder::findOrFail($id);
        $uploaded = [];

        if ($production->attachments) {
            $uploaded = $production->attachments;
        }

        foreach ($request->file('attachments') as $image) {
            $path = $image->store('production-attachments', 'public');
            $uploaded[] = $path;
        }

        $production->update([
            'attachments' => $uploaded,
            'updated_by' => auth('admin')->id(),
        ]);

        return back()->with('success', 'تم رفع الصور بنجاح');
    }

    public function deleteAttachment($id, $index)
    {
        $production = ProductionOrder::findOrFail($id);
        $attachments = $production->attachments ?? [];

        if (isset($attachments[$index])) {
            \Storage::disk('public')->delete($attachments[$index]);
            unset($attachments[$index]);
            $production->update(['attachments' => array_values($attachments)]);
        }

        return back()->with('success', 'تم حذف الصورة');
    }

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:production_orders,id',
            'status' => 'required|in:pending,approved,in_production,ready,shipped,completed,cancelled',
        ]);

        $count = 0;
        foreach ($request->ids as $id) {
            $this->productionService->updateProductionStatus(
                $id,
                $request->status,
                'تحديث حالة مجمعة',
                auth('admin')->id()
            );
            $count++;
        }

        return back()->with('success', "تم تحديث {$count} أمر تصنيع بنجاح");
    }

    // ====== API for AJAX ======

    public function getStats()
    {
        return response()->json($this->productionRepo->getStatistics());
    }

    public function getLateOrders()
    {
        $late = ProductionOrder::late()->with(['order.user', 'product'])->get();
        return response()->json($late);
    }
}
