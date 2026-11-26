@extends('layouts.app')

@section('title', 'Area personale - Delivery Demo')
@section('body-class', 'profile-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endsection

@section('content')
    <header class="profile-header">
        <a href="{{ route('home') }}" class="checkout-logo" aria-label="Torna alla home">
            <span class="brand-wordmark">Delivery Demo</span>
        </a>
        <nav aria-label="Navigazione profilo">
            <a href="{{ route('home') }}">Home</a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit">Esci</button>
            </form>
        </nav>
    </header>

    <main class="profile-main">
        <h1>Area personale</h1>
        <p id="profile-status" class="profile-status" role="status" aria-live="polite">Caricamento del profilo...</p>

        <section class="profile-panel" aria-labelledby="profile-details-title">
            <h2 id="profile-details-title">I tuoi dati</h2>
            <dl class="profile-details">
                <div><dt>Nome</dt><dd id="profile-name"></dd></div>
                <div><dt>Cognome</dt><dd id="profile-surname"></dd></div>
                <div><dt>Nome utente</dt><dd id="profile-username"></dd></div>
                <div><dt>Email</dt><dd id="profile-email"></dd></div>
            </dl>
        </section>

        <section class="profile-panel" id="favorites" aria-labelledby="favorites-title">
            <h2 id="favorites-title">I miei preferiti</h2>
            <p id="empty-favorites" class="profile-empty hidden">Non hai ancora aggiunto preferiti.</p>
            <div id="profile-favorites" class="profile-favorites"></div>
        </section>

        <section class="profile-panel" aria-labelledby="orders-title">
            <h2 id="orders-title">I tuoi ordini</h2>
            <p id="empty-orders" class="profile-empty hidden">Non hai ancora effettuato ordini.</p>
            <ul id="profile-orders" class="profile-orders"></ul>
        </section>
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('js/profile.js') }}" defer></script>
@endsection
