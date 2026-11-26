<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Delivery Demo')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    @yield('styles')
</head>
<body
    class="@yield('body-class')"
    data-logged-in="{{ auth()->check() ? 'true' : 'false' }}"
    data-csrf-token="{{ csrf_token() }}"
    data-profile-url="{{ route('profile.data') }}"
    data-favorite-url="{{ route('profile.favorites') }}"
    data-checkout-url="{{ route('checkout') }}"
    data-heart-empty-url="{{ asset('images/heart_empty.png.png') }}"
    data-heart-filled-url="{{ asset('images/heart_filled.png.png') }}"
    data-store-placeholder="{{ asset('images/store-placeholder.svg') }}">
    @yield('content')
    @yield('scripts')
</body>
</html>
