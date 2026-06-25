<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'branch_id', 'verification_code'
    ];

    protected $hidden = [
        'password', 'remember_token', 'verification_code'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function generateVerificationCode(): string
    {
        $code = (string) random_int(1000, 9999);
        $this->update(['verification_code' => $code]);
        return $code;
    }

    public function verifyCode(string $code): bool
    {
        return $this->verification_code === $code;
    }

    public function clearVerificationCode(): void
    {
        $this->update(['verification_code' => null]);
    }

    // ====== Role Checks ======
    public function isSuperAdmin() {
        return $this->role === 'super_admin';
    }
    public function isBranchManager() {
        return $this->role === 'branch_manager';
    }
    public function isEmployee() {
        return $this->role === 'employee';
    }
    public function isFactoryManager() {
        return $this->role === 'factory_manager';
    }
    public function isDeliveryEmployee() {
        return $this->role === 'delivery_employee';
    }
    public function canManageFactory() {
        return in_array($this->role, ['super_admin', 'factory_manager', 'branch_manager']);
    }

    // ====== Relations ======
    public function branch() {
        return $this->belongsTo(Branch::class);
    }
    public function assignedOrders() {
        return $this->hasMany(Order::class, 'assigned_to');
    }
    public function productionOrders() {
        return $this->hasMany(ProductionOrder::class, 'created_by');
    }
    public function notifications() {
        return $this->hasMany(FactoryNotification::class);
    }
    public function unreadNotifications() {
        return $this->hasMany(FactoryNotification::class)->where('is_read', false);
    }
}
