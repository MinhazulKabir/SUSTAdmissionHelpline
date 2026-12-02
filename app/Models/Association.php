<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasSafeDescription;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'district', 'description'])]
class Association extends Model
{
    use HasFactory;
    use HasSafeDescription;
    use Searchable;
    use SoftDeletes;

    /**
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return ['name', 'district', 'description'];
    }
}
