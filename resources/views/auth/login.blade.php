@extends('layouts.app')

@section('title', 'Accedi - Delivery Demo')
@section('body-class', 'auth-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
    <main class="auth-container">
        <a href="{{ route('home') }}"><span class="auth-logo">Delivery Demo</span></a>
        <h1>Accedi al tuo account</h1>

        @error('credentials')
            <p class="errore" role="alert">{{ $message }}</p>
        @enderror
        @if ($errors->has('username') || $errors->has('password'))
            <p class="errore" role="alert">Inserisci nome utente e password.</p>
        @endif

        <form name="login" method="POST" action="{{ route('login.authenticate') }}">
            @csrf
            @if ($destination !== 'home')
                <input type="hidden" name="redirect" value="{{ $destination }}">
            @endif
            <p>
                <label>Nome utente
                    <input type="text" name="username" value="{{ old('username') }}" required autocomplete="username">
                </label>
            </p>
            <p>
                <label>Password
                    <input type="password" name="password" required autocomplete="current-password">
                </label>
            </p>
            <p><input type="submit" value="Accedi"></p>
        </form>

        <p class="auth-switch">Non hai un account? <a href="{{ route('signup') }}">Registrati</a></p>
    </main>
@endsection
