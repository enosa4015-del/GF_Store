<?php
namespace App\Http\Controllers\Admin\Factory;

use App\Http\Controllers\Controller;
use App\Http\Services\FactoryNotificationService;
use App\Http\Services\ProductionService;
use App\Models\Order;
use App\Models\ProductionOrder;

class DashboardController extends Controller
{
    protected $productionService;
    protected $notificationService;

    public function __construct(ProductionService $productionService, FactoryNotificationService $notificationService)
    {
        $this->productionService = $productionService;
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $data = $this->productionService->getFactoryDashboardData();
        $lateOrders = ProductionOrder::late()->with(['order.user', 'product'])->get();
        $recentProduction = ProductionOrder::with(['order.user', 'product'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        $recentOrders = Order::customOrders()
            ->with(['user', 'items', 'productionOrders'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $unreadNotifications = $this->notificationService->getNotifications(auth('admin')->id(), 5);

        return view('admin.factory.dashboard', compact(
            'data', 'lateOrders', 'recentProduction', 'recentOrders', 'unreadNotifications'
        ));
    }
}
