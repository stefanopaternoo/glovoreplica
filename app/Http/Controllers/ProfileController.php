<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile');
    }

    public function data(): JsonResponse
    {
        $user = User::query()->findOrFail(Auth::id());
        $favorites = Favorite::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get(['store_title', 'store_image', 'store_tag']);
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['id', 'total_eur', 'currency', 'created_at']);

        return response()->json([
            'user' => $user->only(['username', 'email', 'nome', 'cognome']),
            'favorites' => $favorites,
            'orders' => $orders,
        ]);
    }

    public function updateFavorite(Request $request): JsonResponse
    {
        $rules = [
            'action' => ['required', 'in:add,remove'],
            'title' => ['required', 'string', 'max:100'],
        ];

        if ($request->input('action') === 'add') {
            $rules['image'] = ['required', 'string', 'max:255'];
            $rules['tag'] = ['required', 'string', 'max:100'];
        }

        $data = $request->validate($rules, [
            'action.required' => 'Azione preferito non valida.',
            'action.in' => 'Azione preferito non valida.',
            'title.required' => 'Nome del negozio mancante.',
            'title.max' => 'Il nome del negozio è troppo lungo.',
            'image.required' => 'Immagine del negozio mancante.',
            'tag.required' => 'Dettagli del negozio mancanti.',
        ]);

        $favoriteQuery = Favorite::query()
            ->where('user_id', Auth::id())
            ->where('store_title', $data['title']);

        if ($data['action'] === 'remove') {
            $favoriteQuery->delete();

            return response()->json(['success' => true]);
        }

        $favoriteQuery->firstOrCreate([
            'user_id' => Auth::id(),
            'store_title' => $data['title'],
        ], [
            'store_image' => $data['image'],
            'store_tag' => $data['tag'],
        ]);

        return response()->json(['success' => true]);
    }
}
