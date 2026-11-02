<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::query()->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => UserRole::Editor, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $user = User::query()->create([...$validated, 'is_active' => $request->boolean('is_active')]);

        ActivityLogger::log('created', 'Compte admin créé : '.$user->email, $user);

        return redirect()->route('admin.users.index')->with('status', 'Le compte a été créé.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate($this->rules($user));

        if ($user->is($request->user()) && ($validated['role'] !== UserRole::Admin->value || ! $request->boolean('is_active'))) {
            return back()->withErrors(['role' => 'Vous ne pouvez pas retirer vos propres droits d’administratrice.']);
        }

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update([...$validated, 'is_active' => $request->boolean('is_active')]);

        ActivityLogger::log('updated', 'Compte admin modifié : '.$user->email, $user);

        return redirect()->route('admin.users.index')->with('status', 'Le compte a été enregistré.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $user->delete();
        ActivityLogger::log('deleted', 'Compte admin supprimé : '.$user->email);

        return redirect()->route('admin.users.index')->with('status', 'Le compte a été supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($user)],
            'role' => ['required', new Enum(UserRole::class)],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(10)],
            'is_active' => ['boolean'],
        ];
    }
}
