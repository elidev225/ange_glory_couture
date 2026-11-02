<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\Settings;
use App\Support\SettingsSchema;
use App\Support\Translatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Settings $settings): View
    {
        return view('admin.settings', [
            'settings' => $settings,
            'groups' => SettingsSchema::groups(),
            'steps' => $settings->get('process.steps'),
            'faq' => $settings->get('faq.items'),
            'seo' => $settings->get('seo', []),
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $request->validate($this->rules());

        $values = [];

        foreach (SettingsSchema::fields() as $key => $field) {
            $input = SettingsSchema::input($key);

            $values[$key] = match ($field['type']) {
                'translatable', 'translatable_long' => Translatable::clean($request->input($input)),
                'image', 'video' => $this->storeFile($request, $input, $settings->get($key), $field['type']),
                default => trim((string) $request->input($input)),
            };
        }

        $values['process.steps'] = collect($request->input('steps', []))
            ->take(6)
            ->map(fn (array $step): array => ['title' => Translatable::clean($step['title'] ?? []), 'text' => Translatable::clean($step['text'] ?? [])])
            ->filter(fn (array $step): bool => filled(array_filter($step['title'])))
            ->values()
            ->all();

        $values['faq.items'] = collect($request->input('faq', []))
            ->take(SettingsSchema::MAX_FAQ)
            ->map(fn (array $item): array => ['q' => Translatable::clean($item['q'] ?? []), 'a' => Translatable::clean($item['a'] ?? [])])
            ->filter(fn (array $item): bool => filled(array_filter($item['q'])))
            ->values()
            ->all();

        $values['seo'] = collect(SettingsSchema::SEO_PAGES)
            ->mapWithKeys(fn (string $label, string $page): array => [$page => [
                'title' => Translatable::clean($request->input("seo.{$page}.title")),
                'description' => Translatable::clean($request->input("seo.{$page}.description")),
            ]])
            ->all();

        $settings->put($values);
        ActivityLogger::log('updated', 'Paramètres du site modifiés');

        return redirect()->route('admin.settings.edit', ['onglet' => $request->string('tab')->toString() ?: null])
            ->with('status', 'Les paramètres ont été enregistrés.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $rules = [];

        foreach (SettingsSchema::fields() as $key => $field) {
            $input = SettingsSchema::input($key);

            $rules += match ($field['type']) {
                'translatable' => Translatable::rules($input, required: false, max: 500),
                'translatable_long' => Translatable::rules($input, required: false, max: 10000),
                'email' => [$input => ['nullable', 'email', 'max:190']],
                'url' => [$input => ['nullable', 'url', 'max:255']],
                'image' => [$input => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'], $input.'_remove' => ['boolean']],
                'video' => [$input => ['nullable', 'file', 'mimes:mp4,webm', 'max:51200'], $input.'_remove' => ['boolean']],
                default => [$input => ['nullable', 'string', 'max:255']],
            };
        }

        return $rules + [
            'steps' => ['nullable', 'array', 'max:6'],
            'steps.*.title.*' => ['nullable', 'string', 'max:160'],
            'steps.*.text.*' => ['nullable', 'string', 'max:600'],
            'faq' => ['nullable', 'array', 'max:'.SettingsSchema::MAX_FAQ],
            'faq.*.q.*' => ['nullable', 'string', 'max:300'],
            'faq.*.a.*' => ['nullable', 'string', 'max:2000'],
            'seo' => ['nullable', 'array'],
            'seo.*.title.*' => ['nullable', 'string', 'max:70'],
            'seo.*.description.*' => ['nullable', 'string', 'max:170'],
        ];
    }

    private function storeFile(Request $request, string $input, ?string $currentPath, string $type): ?string
    {
        if ($request->boolean($input.'_remove') || $request->hasFile($input)) {
            if ($currentPath) {
                Storage::disk('public')->delete($currentPath);
            }

            $currentPath = null;
        }

        if ($request->hasFile($input)) {
            return $request->file($input)->store($type === 'video' ? 'site/videos' : 'site', 'public');
        }

        return $currentPath;
    }
}
