<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'discount_percent', 'max_uses', 'used_count',
        'min_order_amount', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_percent' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'min_order_amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function isValid(): bool
    {
        return $this->is_active
            && $this->used_count < $this->max_uses
            && (!$this->expires_at || $this->expires_at->isFuture());
    }

    public function apply()
    {
        $this->increment('used_count');
    }
}
