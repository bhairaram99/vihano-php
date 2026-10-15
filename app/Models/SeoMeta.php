<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoMeta extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'seo_title',
        'meta_description',
        'canonical_url',
        'robots_index',
        'robots_follow',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'twitter_card',
        'json_ld_schema',
        'sitemap_include',
        'sitemap_changefreq',
        'sitemap_priority',
    ];

    protected function casts(): array
    {
        return [
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
            'sitemap_include' => 'boolean',
            'json_ld_schema' => 'array',
            'sitemap_priority' => 'float',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function getRobotsDirective(): string
    {
        $index = $this->robots_index ? 'index' : 'noindex';
        $follow = $this->robots_follow ? 'follow' : 'nofollow';
        return "{$index}, {$follow}";
    }
}
