<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends notification emails to the studio without breaking the visitor's request if mail fails.
 */
class AdminMailer
{
    public static function send(Mailable $mailable): void
    {
        $recipient = app(Settings::class)->get('notifications.admin_email');

        if (blank($recipient)) {
            return;
        }

        try {
            Mail::to($recipient)->send($mailable);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
