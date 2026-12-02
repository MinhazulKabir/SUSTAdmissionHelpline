<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug'])]
class Role extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (self $role): void {
            if (blank($role->slug) && filled($role->name)) {
                $role->slug = Str::slug($role->name);
            }
        });
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isSystem(): bool
    {
        return in_array($this->slug, [
            UserRole::Admin->value,
            UserRole::Member->value,
        ], true);
    }
}
