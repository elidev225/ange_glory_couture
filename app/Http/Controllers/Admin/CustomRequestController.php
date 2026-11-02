<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CustomRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\CustomRequest;
use App\Models\CustomRequestAttachment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = CustomRequestStatus::tryFrom($request->string('status')->toString());

        return view('admin.custom-requests.index', [
            'requests' => CustomRequest::query()
                ->withCount('attachments')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(CustomRequest $customRequest): View
    {
        return view('admin.custom-requests.show', ['customRequest' => $customRequest->load(['attachments', 'customer'])]);
    }

    public function update(Request $request, CustomRequest $customRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', new Enum(CustomRequestStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $customRequest->update($validated);
        ActivityLogger::log('updated', 'Demande sur mesure de '.$customRequest->name.' : '.$customRequest->status->label(), $customRequest);

        return back()->with('status', 'La demande a été mise à jour.');
    }

    public function attachment(CustomRequest $customRequest, CustomRequestAttachment $attachment): StreamedResponse
    {
        return Storage::disk('local')->response($attachment->path, $attachment->original_name);
    }
}
