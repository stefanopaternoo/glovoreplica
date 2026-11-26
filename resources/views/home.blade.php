@extends('layouts.app')

@section('title', 'Delivery Demo | Consegna a domicilio')
@section('body-class', 'home-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endsection

@section('content')
    <header id="main-header">
        <nav id="navbar">
            <div class="nav-left">
                <a href="{{ route('home') }}" id="logo" class="brand-wordmark">Delivery Demo</a>
            </div>

            <div id="mobile-menu" aria-label="Menu">
                <div></div>
                <div></div>
                <div></div>
            </div>

            <div class="nav-right" id="nav-links">
                @auth
                    <a href="{{ route('profile') }}" class="btn-secondary">Il mio profilo</a>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="btn-primary">Esci</button>
                    </form>
                @else
                    <a href="{{ route('signup') }}" class="btn-secondary">Registrati</a>
                    <a href="{{ route('login') }}" class="btn-primary">Accedi</a>
                @endauth
            </div>

            <div class="header-actions">
                @auth
                    <a href="{{ route('profile') }}#favorites" id="favorites-icon-container" aria-label="I miei preferiti" title="I miei preferiti">
                        <img src="{{ asset('images/heart_filled.png.png') }}" alt="">
                    </a>
                @endauth
                <div id="cart-icon-container" role="link" tabindex="0" aria-label="Apri il carrello">
                    <img src="{{ asset('images/carrello.png') }}" id="cart-icon" alt="">
                    <span id="cart-badge">1</span>
                </div>
            </div>
        </nav>

        <div id="hero">
            <div id="hero-overlay">
                <h1>Cosa vuoi che ti portiamo?</h1>
                <p>Cibo, spesa, farmacia e molto altro consegnati in pochi minuti.</p>
                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Cerca piatti o ristoranti (es. chicken, burger)...">
                    <button type="button" id="search-btn">Cerca</button>
                </div>
            </div>
        </div>
    </header>

    <section id="categories-section">
        <h2>Le categorie più popolari</h2>
        <div class="categories-container">
            <div class="category-card"><span class="category-icon" aria-hidden="true">C</span><span>Cibo</span></div>
            <div class="category-card"><span class="category-icon" aria-hidden="true">S</span><span>Spesa</span></div>
            <div class="category-card"><span class="category-icon" aria-hidden="true">F</span><span>Farmacia</span></div>
            <div class="category-card"><span class="category-icon" aria-hidden="true">E</span><span>Express</span></div>
        </div>
    </section>

    <section id="stores-section">
        <h2>I più amati nella tua zona</h2>
        <p id="favorite-feedback" class="favorite-feedback" role="status" aria-live="polite"></p>
        <div id="stores-container" class="stores-container"></div>
    </section>

    <footer id="main-footer">
        <div class="footer-columns">
            <div class="footer-col">
                <h4>Delivery Demo</h4>
                <a href="#">Chi siamo</a>
                <a href="#">Lavora con noi</a>
                <a href="#">Per i partner</a>
            </div>
            <div class="footer-col">
                <h4>Aiuto</h4>
                <a href="#">FAQ / Assistenza</a>
                <a href="#">Contatti</a>
                <a href="#">Condizioni d'uso</a>
            </div>
            <div class="footer-col">
                <h4>Seguici</h4>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Delivery Demo - Progetto Web Programming</p>
        </div>
    </footer>

    <section id="modal-view" class="hidden"></section>
@endsection

@section('scripts')
    <script src="{{ asset('js/script.js') }}" defer></script>
@endsection
