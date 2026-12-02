<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * @return list<string>
     */
    abstract protected static function searchableColumns(): array;

    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $columns = static::searchableColumns();

        $query->where(function (Builder $subQuery) use ($columns, $term): void {
            foreach ($columns as $column) {
                $subQuery->orWhere($column, 'like', "%{$term}%");
            }
        });
    }
}
