<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'expiry_reminders_enabled', 'expiry_reminder_days'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'expiry_reminders_enabled' => 'boolean',
            'expiry_reminder_days' => 'integer',
            'last_expiry_reminded_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke persediaan makanan milik pengguna.
     */
    public function foodItems(): HasMany
    {
        return $this->hasMany(FoodItem::class);
    }

    /**
     * Relasi ke daftar belanja pengguna.
     */
    public function shoppingItems(): HasMany
    {
        return $this->hasMany(ShoppingItem::class);
    }

    /**
     * Relasi ke riwayat penggunaan bahan makanan.
     */
    public function usages(): HasMany
    {
        return $this->hasMany(FoodUsage::class);
    }

    /**
     * Periksa apakah pengguna memiliki hak akses Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Periksa apakah pengguna merupakan User reguler.
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}
