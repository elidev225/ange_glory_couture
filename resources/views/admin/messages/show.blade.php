@extends('layouts.admin')

@section('title', 'Message de '.$message->name)

@section('content')
    <x-admin.page-header :title="'Message de '.$message->name" :subtitle="$message->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm')">
        <x-slot:actions><a href="{{ route('admin.messages.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap items-start gap-5">
        <section class="card flex min-w-0 flex-[2_1_520px] flex-col gap-3">
            <h2 class="text-lg font-semibold">{{ $message->subject ?: 'Sans sujet' }}</h2>
            <p class="whitespace-pre-line text-ink">{{ $message->message }}</p>
        </section>
        <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-5">
            <section class="card flex flex-col gap-2">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'Votre message à Ange Glory Couture')) }}" class="a-btn-primary"><x-admin.icon name="mail" :size="16" class="text-gold-light" />Répondre par e-mail</a>
                @if ($message->phone)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $message->phone) }}" target="_blank" rel="noopener" class="a-btn-light"><x-admin.icon name="whatsapp" :size="16" />Répondre sur WhatsApp</a>
                @endif
                <p class="mt-2 text-ink">{{ $message->email }}@if ($message->phone) · {{ $message->phone }}@endif</p>
            </section>
            <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="card flex flex-col gap-3">
                @csrf
                @method('PUT')
                <label for="status" class="a-label">Statut</label>
                <select id="status" name="status" class="a-input">
                    @foreach (\App\Enums\MessageStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected($message->status === $case)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="a-btn-primary">Enregistrer</button>
            </form>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Supprimer ce message ?">
                @csrf
                @method('DELETE')
                <button type="submit" class="a-btn-danger w-full"><x-admin.icon name="trash" :size="16" />Supprimer</button>
            </form>
        </div>
    </div>
@endsection
