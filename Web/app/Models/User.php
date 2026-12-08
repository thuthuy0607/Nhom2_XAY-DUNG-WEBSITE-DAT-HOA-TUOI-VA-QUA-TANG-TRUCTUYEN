<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'full_name',
        'email',
        'phone',
        'avatar',
        'status',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function assignedDeliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'shipper_id');
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'customer_id');
    }

    public function sellerConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Role helpers per Section 3.1 & III
    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function isSeller(): bool
    {
        return in_array($this->role?->slug, ['seller', 'sales', 'admin']);
    }

    public function isCustomer(): bool
    {
        return $this->role?->slug === 'customer' || empty($this->role?->slug);
    }

    public function isSales(): bool
    {
        return $this->role?->slug === 'sales';
    }

    public function isWarehouse(): bool
    {
        return $this->role?->slug === 'warehouse';
    }

    public function isShipper(): bool
    {
        return $this->role?->slug === 'shipper';
    }

    public function isStaff(): bool
    {
        return in_array($this->role?->slug, ['admin', 'seller', 'sales', 'warehouse', 'shipper']);
    }

    public function hasRole(string|array $roles): bool
    {
        $slug = $this->role?->slug;
        if (!$slug) {
            return false;
        }
        return in_array($slug, (array) $roles, true);
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $role = $this->role;
        if (!$role) {
            return false;
        }

        // Ensure seeded/test roles have their DB pivot synced if permissions table hasn't been seeded yet
        if (\App\Models\Permission::count() === 0) {
            \App\Services\PermissionCatalog::syncForRole($role);
        }

        return $role->permissions()->where('slug', $permissionSlug)->exists();
    }

    public function hasAnyPermission(array $permissionSlugs): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        foreach ($permissionSlugs as $slug) {
            if ($this->hasPermission($slug)) {
                return true;
            }
        }

        return false;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // Accessor for backward compatibility with 'name'
    public function getNameAttribute(): string
    {
        return $this->full_name;
    }
}
