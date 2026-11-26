<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show(): View
    {
        $user = Auth::user();

        return view('checkout', [
            'customerName' => trim($user->nome.' '.$user->cognome),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Inserisci nome e cognome.',
            'name.max' => 'Il nome non può superare 100 caratteri.',
            'address.required' => 'Inserisci l’indirizzo di consegna.',
            'address.max' => 'L’indirizzo non può superare 255 caratteri.',
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $data['name'],
            'delivery_address' => $data['address'],
            'total_eur' => 25.00,
            'currency' => 'EUR',
        ]);

        return redirect()
            ->route('checkout')
            ->with('orderConfirmation', "Ordine #{$order->id} registrato.");
    }
}
