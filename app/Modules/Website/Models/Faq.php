<?php

namespace App\Modules\Website\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['category', 'question', 'question_bn', 'answer', 'answer_bn', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function localizedQuestion(): string
    {
        return app()->getLocale() === 'bn' && filled($this->question_bn) ? (string) $this->question_bn : (string) $this->question;
    }

    public function localizedAnswer(): string
    {
        return app()->getLocale() === 'bn' && filled($this->answer_bn) ? (string) $this->answer_bn : (string) $this->answer;
    }
}
