<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageAdditionalSection extends Model
{
    protected $fillable = ['pages_id', 'kind', 'badge', 'title', 'description', 'image', 'items'];

    protected $casts = ['items' => 'array'];

    public function page()
    {
        return $this->belongsTo(pages::class, 'pages_id');
    }

    public function visibleItems(): array
    {
        return array_values(array_filter($this->items ?? [], fn ($item) =>
            self::hasText($item['title'] ?? '') && self::hasText($item['description'] ?? '')
        ));
    }

    public static function hasText(?string $value): bool
    {
        return trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) !== '';
    }
}
