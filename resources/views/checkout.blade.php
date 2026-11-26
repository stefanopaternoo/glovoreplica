@extends('layouts.app')

@section('title', 'Checkout - Delivery Demo')
@section('body-class', 'checkout-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endsection

@section('content')
    <header class="checkout-header">
        <a href="{{ route('home') }}" class="checkout-logo" aria-label="Torna alla home">
            <span class="brand-wordmark">Delivery Demo</span>
        </a>
        <a href="{{ route('home') }}" class="back-link">Torna allo shopping</a>
    </header>

    <main class="checkout-main">
        <section class="checkout-panel order-panel">
            <h1>Il tuo ordine</h1>
            <article class="order-item">
                <div class="order-item-info">
                    <h2>Ordine Delivery Demo</h2>
                    <p>Consegna standard</p>
                </div>
                <strong>25,00 €</strong>
            </article>
            <div class="order-summary">
                <div><span>Subtotale</span><strong>20,00 €</strong></div>
                <div><span>Consegna</span><strong>5,00 €</strong></div>
                <div class="order-total"><span>Totale</span><strong>25,00 €</strong></div>
            </div>
            <div class="currency-info">
                <span>Valuta di pagamento</span>
                <strong>Euro (€)</strong>
            </div>
        </section>

        <section class="checkout-panel payment-panel">
            <h2>Consegna</h2>
            @if (session('orderConfirmation'))
                <p class="payment-success" role="status">{{ session('orderConfirmation') }}</p>
            @endif
            @if ($errors->any())
                <p class="checkout-error" role="alert">{{ $errors->first() }}</p>
            @endif
            <form id="payment-form" method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <label for="name">Nome e cognome</label>
                <input id="name" name="name" type="text" maxlength="100" placeholder="Mario Rossi" value="{{ old('name', $customerName) }}" required>

                <label for="address">Indirizzo di consegna</label>
                <input id="address" name="address" type="text" maxlength="255" placeholder="Via Roma 10" value="{{ old('address') }}" required>

                <button type="submit" class="pay-button">Conferma ordine - 25,00 €</button>
            </form>
        </section>
    </main>
@endsection
