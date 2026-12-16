<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPagesDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_the_devjobs_layout(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('id="field-email"', false)
            ->assertSee('id="field-password"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('href="'.route('password.request').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('data-theme-toggle', false)
            ->assertDontSee('data-test="account-icon-link"', false)
            ->assertDontSee('aria-label="Account"', false);
    }

    public function test_register_page_uses_the_devjobs_layout(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create your account')
            ->assertSee('id="field-name"', false)
            ->assertSee('id="field-email"', false)
            ->assertSee('id="field-password"', false)
            ->assertSee('id="field-password_confirmation"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('data-test="account-icon-link"', false);
    }

    public function test_a_failed_login_shows_the_error_and_keeps_the_email(): void
    {
        User::factory()->create(['email' => 'jane@example.com']);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => 'jane@example.com', 'password' => 'wrong-password'])
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('value="jane@example.com"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="field-email-error"', false)
            ->assertSee('id="field-email-error"', false);
    }

    public function test_the_other_account_pages_use_the_devjobs_fields(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Forgot your password?')->assertSee('id="field-email"', false);
        $this->get(route('password.reset', ['token' => 'token', 'email' => 'jane@example.com']))
            ->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('value="jane@example.com"', false);

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('password.confirm'))->assertOk()->assertSee('id="field-password"', false);
        $this->actingAs(User::factory()->unverified()->create())->get(route('verification.notice'))->assertOk()->assertSee('Check your email');
    }

    public function test_form_fields_never_echo_a_password(): void
    {
        $this->withSession(['_old_input' => ['password' => 'secret-value', 'email' => 'jane@example.com']])
            ->get(route('login'))
            ->assertOk()
            ->assertDontSee('secret-value');
    }
}
