<?php

namespace App\Modules\Website\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $published_at
 */
class BlogPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'blog_category_id',
        'slug',
        'title',
        'title_bn',
        'excerpt',
        'excerpt_bn',
        'content',
        'content_bn',
        'cover_image',
        'author_id',
        'tags',
        'reading_minutes',
        'published_at',
        'is_published',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<BlogCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function localizedTitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->title_bn) ? (string) $this->title_bn : (string) $this->title;
    }

    public function localizedExcerpt(): string
    {
        return app()->getLocale() === 'bn' && filled($this->excerpt_bn) ? (string) $this->excerpt_bn : (string) ($this->excerpt ?? '');
    }

    public function localizedContent(): string
    {
        return app()->getLocale() === 'bn' && filled($this->content_bn) ? (string) $this->content_bn : (string) $this->content;
    }
}
