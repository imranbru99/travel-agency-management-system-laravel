<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class CmsPage extends Model
{
    protected $fillable = ['slug', 'title', 'title_bn', 'body', 'body_bn', 'seo_title', 'seo_description', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function localizedTitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->title_bn) ? (string) $this->title_bn : (string) $this->title;
    }

    public function localizedBody(): string
    {
        return app()->getLocale() === 'bn' && filled($this->body_bn) ? (string) $this->body_bn : (string) ($this->body ?? '');
    }
}
