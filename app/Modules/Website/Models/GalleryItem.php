<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['type', 'category', 'title', 'title_bn', 'media_url', 'thumbnail_url', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function localizedTitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->title_bn) ? (string) $this->title_bn : (string) $this->title;
    }
}
