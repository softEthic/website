<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Database\Seeders\CmsSeeder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Notification;

it('queues account emails in the member\'s language', function (string $locale) {
    Notification::fake();
    $user = User::factory()->create(['locale' => $locale]);

    $user->sendPasswordResetNotification('a-token');
    $user->sendEmailVerificationNotification();

    Notification::assertSentTo($user, ResetPasswordNotification::class, fn ($notification, $channels, $notifiable, $sentLocale) => $sentLocale === $locale);
    Notification::assertSentTo($user, VerifyEmailNotification::class, fn ($notification, $channels, $notifiable, $sentLocale) => $sentLocale === $locale);
    expect(new ResetPasswordNotification('a-token'))->toBeInstanceOf(ShouldQueue::class)
        ->and(new VerifyEmailNotification)->toBeInstanceOf(ShouldQueue::class);
})->with(['en', 'fr']);

it('renders the branded reset email in English and French', function (string $locale, array $expected) {
    $this->seed(CmsSeeder::class);
    App::setLocale($locale);
    $user = User::factory()->create(['locale' => $locale]);

    $html = (string) (new ResetPasswordNotification('a-token'))->toMail($user)->render();

    expect($html)->toContain(...$expected)
        ->toContain(asset('images/ctm-logo.png'))
        ->toContain('https://github.com/Civic-Tech-Moncton');
})->with([
    'english' => ['en', ['Choose a new password', 'We meet every Tuesday at 18:00, Moncton, NB.', 'See you soon,']],
    'french' => ['fr', ['Choisir un nouveau mot de passe', 'Nous nous rencontrons chaque mardi à 18:00, Moncton (N.-B.).', 'À bientôt,']],
]);
