<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegistration(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }

        return view('auth.signup');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'nome' => trim((string) $request->input('nome')),
            'cognome' => trim((string) $request->input('cognome')),
            'username' => trim((string) $request->input('username')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'nome' => ['required', 'string', 'max:50'],
            'cognome' => ['required', 'string', 'max:50'],
            'username' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z0-9_]+$/', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nome.required' => 'Inserisci il tuo nome.',
            'nome.max' => 'Il nome non può superare 50 caratteri.',
            'cognome.required' => 'Inserisci il tuo cognome.',
            'cognome.max' => 'Il cognome non può superare 50 caratteri.',
            'username.required' => 'Inserisci un nome utente.',
            'username.max' => 'Il nome utente non può superare 15 caratteri.',
            'username.regex' => 'Usa solo lettere, numeri e underscore nel nome utente.',
            'username.unique' => 'Nome utente già utilizzato.',
            'email.required' => 'Inserisci la tua email.',
            'email.email' => 'Inserisci un indirizzo email valido.',
            'email.max' => 'L’email non può superare 100 caratteri.',
            'email.unique' => 'Email già registrata.',
            'password.required' => 'Inserisci una password.',
            'password.min' => 'La password deve contenere almeno 8 caratteri.',
            'password.confirmed' => 'Le password non coincidono.',
        ]);

        $user = User::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'email' => $data['email'],
            'nome' => $data['nome'],
            'cognome' => $data['cognome'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profile');
    }

    public function showLogin(Request $request): View|RedirectResponse
    {
        $destination = $this->safeDestination($request->query('redirect'));

        if (Auth::check()) {
            return redirect()->route($destination);
        }

        return view('auth.login', ['destination' => $destination]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
            'redirect' => ['nullable', 'in:checkout,profile'],
        ], [
            'username.required' => 'Inserisci il tuo nome utente.',
            'password.required' => 'Inserisci la password.',
        ]);

        $user = User::query()->where('username', $data['username'])->first();
        $storedPassword = $user?->getAuthPassword();
        $isHashedPassword = $storedPassword !== null
            && (password_get_info($storedPassword)['algo'] ?? null) !== null;
        $passwordIsValid = $user !== null
            && $storedPassword !== null
            && ($isHashedPassword
                ? Hash::check($data['password'], $storedPassword)
                : hash_equals($storedPassword, $data['password']));

        if (! $passwordIsValid) {
            return back()
                ->withErrors(['credentials' => 'Nome utente o password non validi.'])
                ->withInput($request->only('username', 'redirect'));
        }

        if (! $isHashedPassword) {
            $user->password = Hash::make($data['password']);
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->safeDestination($data['redirect'] ?? null));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function checkUsername(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:15'],
        ]);

        return response()->json([
            'exists' => User::query()->where('username', $data['q'])->exists(),
        ]);
    }

    public function checkEmail(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:100'],
        ]);

        return response()->json([
            'exists' => User::query()->where('email', mb_strtolower($data['q']))->exists(),
        ]);
    }

    private function safeDestination(?string $destination): string
    {
        return in_array($destination, ['checkout', 'profile'], true)
            ? $destination
            : 'home';
    }
}
