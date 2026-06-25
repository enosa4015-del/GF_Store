<?php
namespace App\Http\Controllers\Admin\Factory;

use App\Http\Controllers\Controller;
use App\Http\Services\FactoryNotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(FactoryNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $notifications = $this->notificationService->getNotifications(auth('admin')->id(), 50);
        return view('admin.factory.notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id);
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(auth('admin')->id());
        return back()->with('success', 'تم تحديد الكل كمقروء');
    }

    public function getUnreadCount()
    {
        $count = $this->notificationService->getUnreadCount(auth('admin')->id());
        return response()->json(['count' => $count]);
    }
}
