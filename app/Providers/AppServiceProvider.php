<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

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
        Carbon::setLocale('id');

        ResetPassword::toMailUsing(fn ($user, $token) => (new MailMessage)
            ->subject('Buat Password Baru Rumahgue')
            ->greeting('Halo, ' . $user->nama . '!')
            ->line('Kami menerima permintaan untuk mengganti password akunmu.')
            ->action('Buat Password Baru', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Link ini berlaku 60 menit. Kalau kamu tidak memintanya, abaikan saja email ini.')
            ->salutation('Salam, Tim Rumahgue'));
    }
}
