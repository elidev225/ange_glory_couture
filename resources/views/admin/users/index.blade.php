@extends('layouts.admin')

@section('title', 'Utilisateurs')

@section('content')
    <x-admin.page-header title="Utilisateurs de l’admin" subtitle="Administratrice : accès complet. Éditrice : contenu, commandes et messages, sans les paramètres ni les comptes.">
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouveau compte</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card overflow-x-auto">
        <table class="table-admin">
            <thead><tr><th scope="col">Nom</th><th scope="col">Rôle</th><th scope="col">Statut</th><th scope="col">Dernière connexion</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td><span class="flex flex-col"><span class="font-semibold">{{ $user->name }}</span><span class="text-xs text-muted">{{ $user->email }}</span></span></td>
                        <td><x-admin.badge :tone="$user->isAdmin() ? 'navy' : 'blue'">{{ $user->role->label() }}</x-admin.badge></td>
                        <td><x-admin.badge :tone="$user->is_active ? 'green' : 'gray'">{{ $user->is_active ? 'Actif' : 'Désactivé' }}</x-admin.badge></td>
                        <td class="text-ink">{{ $user->last_login_at?->locale('fr')->diffForHumans() ?? 'Jamais' }}</td>
                        <td class="text-right"><a href="{{ route('admin.users.edit', $user) }}" class="icon-btn ml-auto" aria-label="Modifier"><x-admin.icon name="edit" :size="16" /></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
