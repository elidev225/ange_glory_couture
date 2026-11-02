<?php

namespace App\Http\Controllers\Site;

use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use App\Support\AdminMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.contact');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $message = ContactMessage::query()->create([
            ...$request->safe()->except('website'),
            'status' => MessageStatus::Unread,
            'locale' => app()->getLocale(),
        ]);

        AdminMailer::send(new NewContactMessageMail($message));

        return redirect()->route('contact')->with('status', __('Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.'));
    }
}
