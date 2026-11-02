<?php

namespace App\Http\Controllers\Site;

use App\Enums\CustomRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomRequestRequest;
use App\Mail\NewCustomRequestMail;
use App\Models\CustomRequest;
use App\Support\AdminMailer;
use Illuminate\Http\RedirectResponse;

class CustomRequestController extends Controller
{
    public function store(StoreCustomRequestRequest $request): RedirectResponse
    {
        $customRequest = CustomRequest::query()->create([
            ...$request->safe()->except(['inspirations', 'website']),
            'customer_id' => $request->user('customer')?->id,
            'status' => CustomRequestStatus::New,
            'locale' => app()->getLocale(),
        ]);

        foreach ($request->file('inspirations', []) as $file) {
            $customRequest->attachments()->create([
                'path' => $file->store('custom-requests'),
                'original_name' => str($file->getClientOriginalName())->limit(120)->toString(),
            ]);
        }

        AdminMailer::send(new NewCustomRequestMail($customRequest));

        return redirect()->to(route('process').'#demande')
            ->with('status', __('Merci ! Votre demande de création a bien été reçue. Ange Glory vous recontacte très vite.'));
    }
}
