<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['source', 'middle_point', 'destination', 'cost'])]
class Transportation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    /**
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return ['source', 'middle_point', 'destination', 'cost'];
    }

    #[Scope]
    protected function matchingRoute(Builder $query, ?string $source, ?string $destination): void
    {
        if (filled($source)) {
            $query->where('source', $source);
        }

        if (filled($destination)) {
            $query->where('destination', $destination);
        }
    }

    public function formattedCost(): string
    {
        $cost = trim((string) $this->cost);

        if ($cost === '') {
            return 'Fare varies';
        }

        if (is_numeric($cost)) {
            return '৳'.$cost.' BDT';
        }

        return $cost;
    }
}
