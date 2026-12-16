<?php

namespace App\Providers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();
        $this->configureEmails();
        $this->configureDemo();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Word the account emails for devjobs. Their look comes from the devjobs mail
     * theme (resources/views/vendor/mail).
     */
    protected function configureEmails(): void
    {
        VerifyEmail::toMailUsing(fn (object $notifiable, string $url): MailMessage => (new MailMessage)
            ->subject(__('Confirm your email for :app', ['app' => config('app.name')]))
            ->greeting(__('Confirm your email'))
            ->line(__('Thanks for signing up to :app. Confirm this is your email address, and you can set up your company and post jobs.', ['app' => config('app.name')]))
            ->action(__('Confirm email'), $url)
            ->line(__('If you didn’t create an account, you can ignore this email.'))
            ->salutation(__('The :app team', ['app' => config('app.name')])),
        );

        ResetPassword::toMailUsing(function (CanResetPassword $notifiable, string $token): MailMessage {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject(__('Reset your :app password', ['app' => config('app.name')]))
                ->greeting(__('Reset your password'))
                ->line(__('We got a request to reset the password for your :app account.', ['app' => config('app.name')]))
                ->action(__('Choose a new password'), $url)
                ->line(__('This link expires in :count minutes. If you didn’t ask to reset your password, you can ignore this email and your password stays the same.', [
                    'count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
                ]))
                ->salutation(__('The :app team', ['app' => config('app.name')]));
        });
    }

    /**
     * Demo accounts (config/demo.php): limit how many one IP address can start, and
     * delete one as soon as it logs out, since nobody can sign back in to it.
     */
    protected function configureDemo(): void
    {
        RateLimiter::for('demo', fn (Request $request): Limit => Limit::perHour(config()->integer('demo.per_ip_per_hour'))->by($request->ip()));

        Event::listen(function (Logout $event): void {
            if ($event->user instanceof User && $event->user->isDemo()) {
                $event->user->prune();
            }
        });
    }
}
