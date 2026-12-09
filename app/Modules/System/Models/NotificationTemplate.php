<?php

namespace App\Modules\System\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $fillable = [
        'key',
        'name',
        'channel',
        'subject',
        'body_en',
        'body_bn',
        'variables',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  array<string, string|int|float>  $vars
     */
    public function render(array $vars = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $body = ($locale === 'bn' && filled($this->body_bn)) ? (string) $this->body_bn : (string) $this->body_en;

        foreach ($vars as $k => $v) {
            $body = str_replace('{'.$k.'}', (string) $v, $body);
        }

        return $body;
    }
}
