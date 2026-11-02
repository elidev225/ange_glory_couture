@extends('layouts.admin')

@section('title', 'Demande de '.$customRequest->name)

@section('content')
    <x-admin.page-header :title="'Demande de '.$customRequest->name" :subtitle="'Reçue le '.$customRequest->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm').' · langue : '.strtoupper($customRequest->locale)">
        <x-slot:actions><a href="{{ route('admin.custom-requests.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap items-start gap-5">
        <div class="flex min-w-0 flex-[2_1_520px] flex-col gap-5">
            <section class="card flex flex-col gap-3">
                <div class="flex flex-wrap gap-2">
                    <x-admin.badge :tone="$customRequest->status->tone()">{{ $customRequest->status->label() }}</x-admin.badge>
                    @if ($customRequest->occasion)<span class="badge-gray">{{ $customRequest->occasion }}</span>@endif
                    @if ($customRequest->event_date)<span class="badge-gray">Événement : {{ $customRequest->event_date->locale('fr')->isoFormat('D MMM YYYY') }}</span>@endif
                </div>
                <h2 class="text-base font-semibold">Son idée</h2>
                <p class="whitespace-pre-line text-ink">{{ $customRequest->description }}</p>
            </section>
            @if ($customRequest->attachments->isNotEmpty())
                <section class="card flex flex-col gap-3">
                    <h2 class="text-base font-semibold">Photos d’inspiration</h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($customRequest->attachments as $attachment)
                            <a href="{{ route('admin.custom-requests.attachment', [$customRequest, $attachment]) }}" target="_blank" rel="noopener">
                                <img src="{{ route('admin.custom-requests.attachment', [$customRequest, $attachment]) }}" alt="{{ $attachment->original_name }}" class="size-36 rounded-2xl object-cover">
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
        <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-5">
            <section class="card flex flex-col gap-2">
                <h2 class="text-base font-semibold">Contact</h2>
                <a href="mailto:{{ $customRequest->email }}" class="text-ink hover:text-navy">{{ $customRequest->email }}</a>
                @if ($customRequest->phone)
                    <span class="text-ink">{{ $customRequest->phone }}</span>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $customRequest->phone) }}" target="_blank" rel="noopener" class="a-btn-primary mt-2"><x-admin.icon name="whatsapp" :size="16" class="text-gold-light" />Écrire sur WhatsApp</a>
                @endif
                @if ($customRequest->customer)
                    <a href="{{ route('admin.customers.show', $customRequest->customer) }}" class="text-sm font-semibold underline">Voir sa fiche cliente</a>
                @endif
            </section>
            <form action="{{ route('admin.custom-requests.update', $customRequest) }}" method="POST" class="card flex flex-col gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="a-label">Statut</label>
                    <select id="status" name="status" class="a-input">
                        @foreach (\App\Enums\CustomRequestStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected($customRequest->status === $case)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="admin_notes" class="a-label">Notes internes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="a-input">{{ old('admin_notes', $customRequest->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="a-btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
