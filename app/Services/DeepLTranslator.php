<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Translates admin content between French and English with the DeepL API.
 */
class DeepLTranslator
{
    public function isConfigured(): bool
    {
        return filled(config('services.deepl.key'));
    }

    public function translate(string $text, string $from, string $to): ?string
    {
        if (! $this->isConfigured() || trim($text) === '') {
            return null;
        }

        try {
            $response = Http::connectTimeout(3)
                ->timeout(8)
                ->withHeaders(['Authorization' => 'DeepL-Auth-Key '.config('services.deepl.key')])
                ->asJson()
                ->post(config('services.deepl.url'), [
                    'text' => [$text],
                    'source_lang' => strtoupper($from),
                    'target_lang' => $to === 'en' ? 'EN-US' : strtoupper($to),
                    'preserve_formatting' => true,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('DeepL is unreachable.', ['message' => $exception->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('DeepL translation failed.', ['status' => $response->status()]);

            return null;
        }

        return $response->json('translations.0.text');
    }
}
