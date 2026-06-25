<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Cake extends Model
{
    protected $fillable = [
        'name', 'price', 'photo', 'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
