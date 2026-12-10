<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = auth()->user();

        $canBypassTenant = $user->can('plateforme.bypass_tenant');

        // Bloquer la connexion si l'établissement de l'utilisateur est désactivé
        if (!$canBypassTenant && $user->ecole && !$user->ecole->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => "Votre établissement est actuellement désactivé. Veuillez contacter l'administrateur de la plateforme.",
            ]);
        }

        // Vérifier l'expiration de l'abonnement (après les 10 jours de grâce)
        if (!$canBypassTenant && $user->ecole) {
            $subscription = $user->ecole->activeSubscription;
            if ($subscription && $subscription->isBlocked()) {
                if ($user->can('mon_abonnement.view')) {
                    $request->session()->regenerate();
                    return redirect()->route('school.subscription.index')->with(
                        'error',
                        "L'abonnement de votre établissement a expiré (période de grâce de 10 jours dépassée). Veuillez contacter l'administrateur de la plateforme."
                    );
                }

                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => "L'abonnement de votre établissement a expiré. Veuillez contacter la direction de votre école.",
                ]);
            }
        }

        $request->session()->regenerate();

        if ($user->can('portail_parent.access') && !$user->can('dashboard.ecole.view') && !$user->can('dashboard.plateforme.view')) {
            return redirect()->route('parent.dashboard');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
