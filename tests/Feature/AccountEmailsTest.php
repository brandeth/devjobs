<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountEmailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.name' => 'devjobs']);
    }

    public function test_the_verification_email_uses_the_devjobs_wording_and_theme(): void
    {
        $user = User::factory()->unverified()->create();
        $mail = (new VerifyEmail)->toMail($user);

        $this->assertSame('Confirm your email for devjobs', $mail->subject);
        $this->assertSame('Confirm email', $mail->actionText);
        $this->assertStringContainsString('/email/verify/'.$user->id.'/', $mail->actionUrl);

        $html = (string) $mail->render();

        $this->assertStringContainsString('Confirm your email', $html);
        $this->assertStringContainsString('The devjobs team', $html);
        $this->assertStringContainsString('background-color: #5964E0', $html, 'The header band and button are violet.');
        $this->assertStringContainsString("font-family: 'Kumbh Sans'", $html);
        $this->assertStringNotContainsString('Laravel', $html);
    }

    public function test_the_password_reset_email_links_to_the_reset_page(): void
    {
        $user = User::factory()->create(['email' => 'jane@example.com']);
        $mail = (new ResetPassword('a-token'))->toMail($user);

        $this->assertSame('Reset your devjobs password', $mail->subject);
        $this->assertSame('Choose a new password', $mail->actionText);
        $this->assertSame(route('password.reset', ['token' => 'a-token', 'email' => 'jane@example.com']), $mail->actionUrl);

        $html = (string) $mail->render();

        $this->assertStringContainsString('This link expires in 60 minutes.', $html);
        $this->assertStringNotContainsString('Laravel', $html);
    }

    public function test_the_emails_preview_on_the_design_system(): void
    {
        $this->get(route('design-system.email', 'verify-email'))->assertOk()->assertSee('Confirm your email');
        $this->get(route('design-system.email', 'reset-password'))->assertOk()->assertSee('Reset your password');

        $this->get(route('design-system'))
            ->assertSee('href="'.route('design-system.email', 'verify-email').'"', false)
            ->assertSee('href="'.route('design-system.error', 404).'"', false);
    }
}
