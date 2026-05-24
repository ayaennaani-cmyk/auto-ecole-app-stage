<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;



use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginNotificationMail;
use Illuminate\Auth\Events\Registered;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
  public function boot(): void
{
    // Gate : Accès exclusif Admin
    \Illuminate\Support\Facades\Gate::define('access-admin', function (\App\Models\User $user) {
        return $user->role === \App\Enums\UserRole::ADMIN;
    });

    // Gate : Accès exclusif Assistante
    \Illuminate\Support\Facades\Gate::define('access-assistante', function (\App\Models\User $user) {
        return $user->role === \App\Enums\UserRole::ASSISTANTE;
    });

    // Gate : Gestion des utilisateurs
    \Illuminate\Support\Facades\Gate::define('manage-users', function (\App\Models\User $user) {
        return in_array($user->role, [\App\Enums\UserRole::ADMIN, \App\Enums\UserRole::ASSISTANTE]);
    });

    // Gate : Gestion des formations
    \Illuminate\Support\Facades\Gate::define('manage-formations', function (\App\Models\User $user) {
        return $user->role === \App\Enums\UserRole::ADMIN;
    });

    // Gate : Gestion des réservations
    \Illuminate\Support\Facades\Gate::define('manage-reservations', function (\App\Models\User $user) {
        return in_array($user->role, [\App\Enums\UserRole::ADMIN, \App\Enums\UserRole::ASSISTANTE]);
    });

    // Gate : Gestion des paiements
    \Illuminate\Support\Facades\Gate::define('manage-paiements', function (\App\Models\User $user) {
        return in_array($user->role, [\App\Enums\UserRole::ADMIN, \App\Enums\UserRole::ASSISTANTE]);
    });

    // Notification Email Login
    \Event::listen(Login::class, function ($event) {

        Mail::to($event->user->email)
            ->send(new LoginNotificationMail($event->user));

    });


    \Event::listen(Registered::class, function ($event) {

    Mail::to($event->user->email)
        ->send(new LoginNotificationMail($event->user));

});
}
}
