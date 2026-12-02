<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Support\HtmlSanitizer;
use Illuminate\Support\Str;

trait HasSafeDescription
{
    public function safeDescription(): string
    {
        return HtmlSanitizer::toSafeHtml($this->description);
    }

    public function plainExcerpt(int $limit = 140): string
    {
        return Str::limit(HtmlSanitizer::toPlainText($this->description), $limit);
    }
}
