<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'locale', 'subscribed_at'];

    protected function casts(): array
    {
        return ['subscribed_at' => 'datetime'];
    }
}
