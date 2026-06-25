<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FactoryNotification extends Model
{
    protected $fillable = [
        'admin_id', 'type', 'message', 'action_url', 'is_read'
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
