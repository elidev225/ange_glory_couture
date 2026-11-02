@extends('layouts.admin')

@section('title', $user->exists ? 'Modifier le compte' : 'Nouveau compte')

@section('content')
    <x-admin.page-header :title="$user->exists ? $user->name : 'Nouveau compte admin'">
        <x-slot:actions><a href="{{ route('admin.users.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="card flex max-w-[720px] flex-col gap-5">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="a-label">Nom *</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="a-input">
                @error('name')<p class="a-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="a-label">E-mail *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="a-input">
                @error('email')<p class="a-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="role" class="a-label">Rôle</label>
                <select id="role" name="role" class="a-input">
                    @foreach (\App\Enums\UserRole::cases() as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                @error('role')<p class="a-error">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-end"><x-admin.toggle name="is_active" label="Compte actif" :checked="$user->is_active" /></div>
            <div>
                <label for="password" class="a-label">{{ $user->exists ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe *' }}</label>
                <input id="password" type="password" name="password" autocomplete="new-password" class="a-input">
                @error('password')<p class="a-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="a-label">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="a-input">
            </div>
        </div>
        <button type="submit" class="a-btn-primary self-start">Enregistrer</button>
    </form>

    @if ($user->exists && ! $user->is(auth()->user()))
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Supprimer ce compte admin ?" class="self-start">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn-danger"><x-admin.icon name="trash" :size="16" />Supprimer le compte</button>
        </form>
    @endif
@endsection
