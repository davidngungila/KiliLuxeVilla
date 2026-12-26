<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'page_key', 'label', 'slug',
        'title', 'meta_description', 'focus_keyword', 'secondary_keywords',
        'canonical_url', 'robots',
        'og_title', 'og_description', 'og_image',
        'twitter_card', 'twitter_title', 'twitter_description', 'twitter_image',
        'image_alt',
        'schema_type', 'schema_markup',
        'header_scripts',
    ];

    protected function casts(): array
    {
        return [
            'secondary_keywords' => 'array',
            'schema_markup' => 'array',
        ];
    }
}
