<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

// Page principale : accessible uniquement une fois connecté
Route::get('/', function (Request $request) {
    if (! $request->session()->get('acces')) {
        return redirect('/connexion');
    }
    return view('grumes');
});

Route::get('/connexion', function (Request $request) {
    return $request->session()->get('acces') ? redirect('/') : view('login');
});

Route::post('/connexion', function (Request $request) {
    $cle = 'connexion:' . $request->ip();

    // Maximum 5 essais par minute
    if (RateLimiter::tooManyAttempts($cle, 5)) {
        $s = RateLimiter::availableIn($cle);
        return back()->withErrors(['mot_de_passe' => "Trop d'essais. Réessayez dans {$s} secondes."]);
    }

    $hash = config('grumes.hash');

    if ($hash && Hash::check((string) $request->input('mot_de_passe'), $hash)) {
        RateLimiter::clear($cle);
        $request->session()->regenerate();
        $request->session()->put('acces', true);
        return redirect('/');
    }

    RateLimiter::hit($cle, 60);
    return back()->withErrors(['mot_de_passe' => 'Mot de passe incorrect.']);
});

Route::post('/deconnexion', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/connexion');
});
