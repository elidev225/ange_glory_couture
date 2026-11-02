@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <x-admin.page-header title="Messages" subtitle="Reçus depuis le formulaire de contact. Vous recevez aussi chaque message par e-mail." />

    <nav aria-label="Filtrer par statut" class="flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.messages.index') }}" @class(['a-btn shrink-0', 'bg-navy text-white' => ! $status, 'bg-white text-navy' => $status])>Tous</a>
        @foreach (\App\Enums\MessageStatus::cases() as $case)
            <a href="{{ route('admin.messages.index', ['status' => $case->value]) }}" @class(['a-btn shrink-0', 'bg-navy text-white' => $status === $case, 'bg-white text-navy' => $status !== $case])>{{ $case->label() }}</a>
        @endforeach
    </nav>

    <section class="card flex flex-col gap-2">
        @forelse ($messages as $message)
            <a href="{{ route('admin.messages.show', $message) }}" @class(['flex flex-wrap items-center gap-4 rounded-2xl px-4 py-3.5 transition hover:bg-panel', 'bg-gold-wash/40' => $message->status === \App\Enums\MessageStatus::Unread])>
                <span aria-hidden="true" class="flex size-10 items-center justify-center rounded-full bg-lilac text-xs font-bold">{{ Str::upper(Str::substr($message->name, 0, 2)) }}</span>
                <span class="flex min-w-0 flex-1 flex-col">
                    <span @class(['truncate', 'font-bold' => $message->status === \App\Enums\MessageStatus::Unread, 'font-medium' => $message->status !== \App\Enums\MessageStatus::Unread])>{{ $message->name }} · {{ $message->subject ?: 'Sans sujet' }}</span>
                    <span class="truncate text-ink">{{ Str::limit($message->message, 120) }}</span>
                </span>
                <x-admin.badge :tone="$message->status->tone()">{{ $message->status->label() }}</x-admin.badge>
                <span class="text-xs text-muted">{{ $message->created_at->locale('fr')->diffForHumans() }}</span>
            </a>
        @empty
            <p class="py-8 text-center text-muted">Aucun message.</p>
        @endforelse
        {{ $messages->links() }}
    </section>
@endsection
