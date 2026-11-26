@extends('layouts.app')

@section('title', 'Registrati - Delivery Demo')
@section('body-class', 'auth-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
    <main class="auth-container">
        <a href="{{ route('home') }}"><span class="auth-logo">Delivery Demo</span></a>
        <h1>Crea il tuo account</h1>

        @if ($errors->any())
            <div class="errore" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form name="signup" method="POST" action="{{ route('signup.store') }}"
            data-check-username="{{ route('check.username') }}"
            data-check-email="{{ route('check.email') }}">
            @csrf
            <p>
                <label>Nome
                    <input type="text" name="nome" required maxlength="50" value="{{ old('nome') }}">
                </label>
                <span class="errore hidden">Inserisci il tuo nome</span>
            </p>
            <p>
                <label>Cognome
                    <input type="text" name="cognome" required maxlength="50" value="{{ old('cognome') }}">
                </label>
                <span class="errore hidden">Inserisci il tuo cognome</span>
            </p>
            <p>
                <label>Nome utente
                    <input type="text" name="username" required maxlength="15" pattern="[a-zA-Z0-9_]{1,15}" title="Usa solo lettere, numeri e underscore (max 15 caratteri)" value="{{ old('username') }}">
                </label>
                <span class="errore hidden">Username non disponibile o non valido</span>
            </p>
            <p>
                <label>Email
                    <input type="email" name="email" required maxlength="100" value="{{ old('email') }}">
                </label>
                <span class="errore hidden">Email non valida o già in uso</span>
            </p>
            <p>
                <label>Password
                    <input type="password" name="password" required minlength="8">
                </label>
                <span class="errore hidden">Inserisci almeno 8 caratteri</span>
            </p>
            <p>
                <label>Conferma Password
                    <input type="password" name="password_confirmation" required minlength="8">
                </label>
                <span class="errore hidden">Le password non coincidono</span>
            </p>
            <p><input type="submit" value="Registrati"></p>
        </form>

        <p class="auth-switch">Hai già un account? <a href="{{ route('login') }}">Accedi</a></p>
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('js/signup.js') }}" defer></script>
@endsection
