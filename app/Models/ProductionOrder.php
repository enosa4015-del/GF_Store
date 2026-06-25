<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id', 'product_id', 'quantity', 'status',
        'estimated_minutes', 'started_at', 'completed_at',
        'production_notes', 'admin_notes', 'assigned_to',
        'attachments', 'is_late', 'created_by', 'updated_by'
    ];

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
            'is_late' => 'boolean',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function statusLogs()
    {
        return $this->hasMany(ProductionStatusLog::class);
    }

    public function scopeInProduction($query)
    {
        return $query->where('status', 'in_production');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'ready');
    }

    public function scopeLate($query)
    {
        return $query->where('is_late', true)->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
