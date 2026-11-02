<?php

namespace App\Support;

class WhatsApp
{
    public function __construct(private Settings $settings) {}

    public function isConfigured(): bool
    {
        return $this->number() !== '';
    }

    /**
     * The WhatsApp number in international format, digits only (wa.me format).
     */
    public function number(): string
    {
        return preg_replace('/\D+/', '', (string) $this->settings->get('contact.whatsapp')) ?? '';
    }

    public function url(string $message = ''): string
    {
        $url = 'https://wa.me/'.$this->number();

        return $message === '' ? $url : $url.'?text='.rawurlencode($message);
    }
}
