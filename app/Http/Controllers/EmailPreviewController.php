<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Support\Renderable;
use LogicException;

/**
 * Shows the account emails in the browser, as they'd be sent, for the design system.
 * Uses a sample user that isn't saved, so the links in them don't work.
 * Not available in production (see routes/web.php).
 */
class EmailPreviewController extends Controller
{
    public const EMAILS = ['verify-email', 'reset-password'];

    /**
     * The email as Laravel builds it: a MailMessage, or a Mailable if a notification is
     * customised that way. Either one renders as the email's HTML.
     */
    public function __invoke(string $email): Renderable
    {
        $user = User::factory()->make(['name' => 'Jane Doe', 'email' => 'jane@example.com']);
        $user->id = 1;

        $message = match ($email) {
            'verify-email' => (new VerifyEmail)->toMail($user),
            'reset-password' => (new ResetPassword('sample-token'))->toMail($user),
            default => abort(404),
        };

        if (! $message instanceof Renderable) {
            throw new LogicException('The '.$email.' email can’t be shown in the browser.');
        }

        return $message;
    }
}
