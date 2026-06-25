<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar', 'is_active', 'verification_code'
    ];

    protected $hidden = [
        'password', 'remember_token', 'verification_code'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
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

    public function orders() {
        return $this->hasMany(Order::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
    public function addresses() {
        return $this->hasMany(Address::class);
    }
    public function cart() {
        return $this->hasOne(Cart::class);
    }
}
