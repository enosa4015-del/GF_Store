<?php
namespace App\Http\Services;

use App\Models\Admin;
use App\Models\FactoryNotification;

class FactoryNotificationService
{
    public function notifyAdmins($type, $message, $actionUrl = null, $roles = ['super_admin', 'factory_manager', 'branch_manager'])
    {
        $admins = Admin::whereIn('role', $roles)->where('is_active', true)->get();

        foreach ($admins as $admin) {
            FactoryNotification::create([
                'admin_id' => $admin->id,
                'type' => $type,
                'message' => $message,
                'action_url' => $actionUrl,
            ]);
        }
    }

    public function getUnreadCount($adminId)
    {
        return FactoryNotification::where('admin_id', $adminId)
            ->where('is_read', false)
            ->count();
    }

    public function getNotifications($adminId, $limit = 20)
    {
        return FactoryNotification::where('admin_id', $adminId)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();
    }

    public function markAsRead($notificationId)
    {
        return FactoryNotification::where('id', $notificationId)->update(['is_read' => true]);
    }

    public function markAllAsRead($adminId)
    {
        return FactoryNotification::where('admin_id', $adminId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function notifyProductionStatusChange($productionOrder, $oldStatus, $newStatus)
    {
        $message = "تغيير حالة أمر التصنيع #{$productionOrder->id} من {$oldStatus} إلى {$newStatus}";
        $url = route('admin.factory.production.show', $productionOrder->id);

        $this->notifyAdmins('production_status', $message, $url);
    }

    public function notifyOrderReadyForDelivery($order)
    {
        $message = "الطلب #{$order->order_number} جاهز للتوصيل";
        $url = route('admin.factory.orders.show', $order->id);

        $this->notifyAdmins('order_ready', $message, $url, ['super_admin', 'factory_manager', 'delivery_employee']);
    }
}
