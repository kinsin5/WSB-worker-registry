<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/\A[\p{L}]+(?:[ \x{27}\x{2019}-][\p{L}]+)*\z/u',
                'unique:users,name',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'string',
                Rule::in(['employee', 'supervisor']),
            ],
        ], [
            'name.regex' => 'Imię i nazwisko może zawierać tylko litery, spacje, apostrofy i łączniki.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('dashboard.admin')
            ->with('status', 'Użytkownik został utworzony.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($validated['id']);

        // Blokada usuwania własnego konta
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('dashboard.admin')
                ->withErrors([
                    'delete' => 'Nie możesz usunąć własnego konta.',
                ]);
        }

        // Blokada usuwania ostatniego administratora
        if (
            $user->role === User::ROLE_ADMIN
            && User::where('role', User::ROLE_ADMIN)->count() <= 1
        ) {
            return redirect()
                ->route('dashboard.admin')
                ->withErrors([
                    'delete' => 'Nie można usunąć ostatniego administratora systemu.',
                ]);
        }

        // Ochrona historii pracy i komentarzy
        if (
            $user->workEntries()->exists()
            || $user->createdWorkEntries()->exists()
            || $user->workEntryComments()->exists()
        ) {
            return redirect()
                ->route('dashboard.admin')
                ->withErrors([
                    'delete' => 'Nie można usunąć użytkownika posiadającego historię pracy lub komentarze.',
                ]);
        }

        $user->delete();

        return redirect()
            ->route('dashboard.admin')
            ->with('status', 'Użytkownik został usunięty.');
    }

    public function edit(User $user): View
    {
        return view('adminLte.edit', compact('user'));
    }

    public function show(User $user): View
    {
        return view('adminLte.show', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/\A[\p{L}]+(?:[ \x{27}\x{2019}-][\p{L}]+)*\z/u',
                Rule::unique('users', 'name')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => $user->role === User::ROLE_ADMIN
                ? ['required', Rule::in([User::ROLE_ADMIN])]
                : ['required', Rule::in([
                    User::ROLE_EMPLOYEE,
                    User::ROLE_SUPERVISOR,
                ])],
        ], [
            'name.regex' => 'Imię i nazwisko może zawierać tylko litery, spacje, apostrofy i łączniki.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('dashboard.admin')
            ->with('status', 'Dane użytkownika zostały zaktualizowane.');
    }
}
