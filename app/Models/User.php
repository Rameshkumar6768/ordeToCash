<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'company_id',
        'name',
        'email',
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

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasRole(string|array $roleSlugs): bool
    {
        $slugs = is_array($roleSlugs) ? $roleSlugs : [$roleSlugs];
        return $this->roles->contains(function ($role) use ($slugs) {
            return in_array($role->slug, $slugs) || in_array($role->name, $slugs);
        });
    }

    public function isSalesExecutive(): bool
    {
        return $this->hasRole(['sales_executive', 'Sales Executive']);
    }

    public function isSalesManager(): bool
    {
        return $this->hasRole(['sales_manager', 'Sales Manager']);
    }

    public function isWarehouse(): bool
    {
        return $this->hasRole(['warehouse', 'Warehouse']);
    }

    public function isAccounts(): bool
    {
        return $this->hasRole(['accounts', 'Accounts']);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'Admin']);
    }
}
