<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'status', 'order_type',
        'subtotal', 'shipping_cost', 'discount', 'total',
        'estimated_prep_time', 'prep_started_at', 'prep_completed_at',
        'notes', 'address_id', 'branch_id', 'assigned_to'
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'prep_started_at' => 'datetime',
            'prep_completed_at' => 'datetime',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function items() {
        return $this->hasMany(OrderItem::class);
    }
    public function payment() {
        return $this->hasOne(Payment::class);
    }
    public function address() {
        return $this->belongsTo(Address::class);
    }
    public function branch() {
        return $this->belongsTo(Branch::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }

    // ====== Factory / Production Relations ======
    public function productionOrders() {
        return $this->hasMany(ProductionOrder::class);
    }
    public function statusHistories() {
        return $this->hasMany(OrderStatusHistory::class);
    }
    public function assignedAdmin() {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    public function isCustomOrder() {
        return $this->order_type === 'custom';
    }
    public function isReadyOrder() {
        return $this->order_type === 'ready';
    }
    public function scopeCustomOrders($query) {
        return $query->where('order_type', 'custom');
    }
    public function scopeReadyOrders($query) {
        return $query->where('order_type', 'ready');
    }
}
