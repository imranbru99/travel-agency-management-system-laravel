<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['author_name', 'author_role', 'service_type', 'rating', 'quote', 'quote_bn', 'avatar', 'is_featured', 'is_active'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function localizedQuote(): string
    {
        return app()->getLocale() === 'bn' && filled($this->quote_bn) ? (string) $this->quote_bn : (string) $this->quote;
    }
}
