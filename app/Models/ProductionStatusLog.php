<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductionStatusLog extends Model
{
    protected $fillable = [
        'production_order_id', 'from_status', 'to_status',
        'notes', 'changed_by'
    ];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(Admin::class, 'changed_by');
    }
}
