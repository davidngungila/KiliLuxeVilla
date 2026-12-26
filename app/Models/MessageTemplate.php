<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    use EncryptsRouteKey;

    protected $fillable = ['key', 'name', 'channel', 'locale', 'subject', 'body', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function channelLabel(): string
    {
        return ['email' => 'Email', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'][$this->channel] ?? $this->channel;
    }

    public function localeLabel(): string
    {
        return ['en' => 'English', 'sw' => 'Kiswahili'][$this->locale] ?? $this->locale;
    }

    public function render(array $tokens = []): string
    {
        $body = $this->body;
        foreach ($tokens as $key => $value) {
            $body = str_replace(['{{' . $key . '}}', '{{ ' . $key . ' }}'], (string) $value, $body);
        }

        return $body;
    }
}
