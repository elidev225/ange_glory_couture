<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DeepLTranslator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Live FR ⇄ EN translation used by the admin forms.
 */
class TranslationController extends Controller
{
    public function __invoke(Request $request, DeepLTranslator $translator): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'from' => ['required', Rule::in(config('app.supported_locales'))],
            'to' => ['required', Rule::in(config('app.supported_locales')), 'different:from'],
        ]);

        if (! $translator->isConfigured()) {
            return response()->json(['translation' => null, 'error' => 'not_configured'], 503);
        }

        $translation = $translator->translate($validated['text'], $validated['from'], $validated['to']);

        if ($translation === null) {
            return response()->json(['translation' => null, 'error' => 'failed'], 502);
        }

        return response()->json(['translation' => $translation]);
    }
}
