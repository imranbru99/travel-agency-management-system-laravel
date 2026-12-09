<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['position', 'title', 'title_bn', 'subtitle', 'subtitle_bn', 'cta_text', 'cta_text_bn', 'cta_url', 'image_path', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function localizedTitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->title_bn) ? (string) $this->title_bn : (string) $this->title;
    }

    public function localizedSubtitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->subtitle_bn) ? (string) $this->subtitle_bn : (string) ($this->subtitle ?? '');
    }

    public function localizedCta(): string
    {
        return app()->getLocale() === 'bn' && filled($this->cta_text_bn) ? (string) $this->cta_text_bn : (string) ($this->cta_text ?? 'Explore');
    }
}
