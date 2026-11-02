<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = MessageStatus::tryFrom($request->string('status')->toString());

        return view('admin.messages.index', [
            'messages' => ContactMessage::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === MessageStatus::Unread) {
            $message->update(['status' => MessageStatus::Read]);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', new Enum(MessageStatus::class)]]);
        $message->update($validated);

        return back()->with('status', 'Le message a été mis à jour.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        ActivityLogger::log('deleted', 'Message supprimé : '.$message->name);

        return redirect()->route('admin.messages.index')->with('status', 'Le message a été supprimé.');
    }
}
