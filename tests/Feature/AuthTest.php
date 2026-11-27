<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected bool $signIn = false;

    private function account(): User
    {
        return User::factory()->create(['email' => 'carmen@example.com', 'password' => 'geheim123']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['dashboard', 'todos.index', 'shopping.index', 'stores.index', 'finances.index', 'account.edit'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }

        $this->post(route('todos.store'), ['title' => 'Heimlich'])->assertRedirect(route('login'));
        $this->assertDatabaseCount('todos', 0);
    }

    public function test_legal_pages_and_health_check_stay_public(): void
    {
        $this->get(route('legal.imprint'))->assertOk()->assertSee('Impressum')->assertDontSee('Einkaufsliste');
        $this->get(route('legal.privacy'))->assertOk()->assertSee('Datenschutzerklärung');
        $this->get('/up')->assertOk();
    }

    public function test_login_page_renders_in_german_with_csrf_and_reset_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Anmelden')
            ->assertSee('Angemeldet bleiben')
            ->assertSee('name="_token"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee(route('register'), false);
    }

    public function test_login_ignores_email_case(): void
    {
        $this->account();

        $this->post(route('login.store'), ['email' => ' Carmen@Example.com ', 'password' => 'geheim123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_user_can_log_in_and_is_sent_to_intended_page(): void
    {
        $this->account();

        $this->get(route('finances.index'));

        $this->post(route('login.store'), ['email' => 'carmen@example.com', 'password' => 'geheim123'])
            ->assertRedirect(route('finances.index'));

        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->account();

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => 'carmen@example.com', 'password' => 'falsch'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'E-Mail-Adresse oder Passwort ist falsch.']);

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->post(route('login.store'), [])
            ->assertSessionHasErrors([
                'email' => 'Bitte die E-Mail-Adresse eingeben.',
                'password' => 'Bitte das Passwort eingeben.',
            ]);
    }

    public function test_login_is_locked_after_too_many_attempts(): void
    {
        $this->account();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => 'carmen@example.com', 'password' => 'falsch']);
        }

        $this->post(route('login.store'), ['email' => 'carmen@example.com', 'password' => 'geheim123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('Zu viele Anmeldeversuche', session('errors')->first('email'));
    }

    public function test_logged_in_user_is_redirected_away_from_login(): void
    {
        $this->actingAs($this->account())->get(route('login'))->assertRedirect(route('dashboard'));
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs($this->account())
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Du bist abgemeldet.');

        $this->assertGuest();
    }

    public function test_reset_link_is_sent_as_german_queued_mail(): void
    {
        Notification::fake();
        $user = $this->account();

        $this->get(route('password.request'))->assertOk()->assertSee('Passwort vergessen?');

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'carmen@example.com'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user): bool {
            $mail = $notification->toMail($user);

            return $mail->subject === 'Tageskram: Passwort zurücksetzen'
                && str_contains($mail->actionUrl, '/passwort-zuruecksetzen/'.$notification->token);
        });
    }

    public function test_unknown_email_gets_same_message_without_mail(): void
    {
        Notification::fake();
        $this->account();

        $this->post(route('password.email'), ['email' => 'niemand@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = $this->account();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Neues Passwort festlegen')
            ->assertSee('value="carmen@example.com"', false);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'carmen@example.com',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check('neuesPasswort1', $user->refresh()->password));
    }

    public function test_reset_with_invalid_token_or_mismatch_fails(): void
    {
        $user = $this->account();

        $this->post(route('password.update'), [
            'token' => 'ungueltig',
            'email' => $user->email,
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertSessionHasErrors(['email' => 'Der Link ist ungültig oder abgelaufen. Bitte einen neuen anfordern.']);

        $this->post(route('password.update'), [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'kurz',
            'password_confirmation' => 'anders',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('geheim123', $user->refresh()->password));
    }

    public function test_logged_in_user_can_change_password(): void
    {
        $user = $this->account();

        $this->actingAs($user)->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Passwort ändern')
            ->assertSee('carmen@example.com');

        $this->actingAs($user)->put(route('account.password'), [
            'current_password' => 'geheim123',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertRedirect(route('account.edit'))->assertSessionHas('toast.message', 'Passwort geändert');

        $this->assertTrue(Hash::check('neuesPasswort1', $user->refresh()->password));
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $user = $this->account();

        $this->actingAs($user)->from(route('account.edit'))->put(route('account.password'), [
            'current_password' => 'falsch',
            'password' => 'neuesPasswort1',
            'password_confirmation' => 'neuesPasswort1',
        ])->assertRedirect(route('account.edit'))
            ->assertSessionHasErrors(['current_password' => 'Das aktuelle Passwort ist nicht richtig.']);

        $this->assertTrue(Hash::check('geheim123', $user->refresh()->password));
    }

    public function test_console_command_creates_and_updates_account(): void
    {
        $this->artisan('tageskram:user', ['email' => 'neu@example.com', '--name' => 'Carmen'])
            ->expectsQuestion('Passwort (mind. 8 Zeichen)', 'sicher123')
            ->expectsQuestion('Passwort wiederholen', 'sicher123')
            ->expectsOutput('Konto neu@example.com wurde angelegt.')
            ->assertSuccessful();

        $this->artisan('tageskram:user', ['email' => 'neu@example.com'])
            ->expectsQuestion('Passwort (mind. 8 Zeichen)', 'anders456')
            ->expectsQuestion('Passwort wiederholen', 'anders456')
            ->expectsOutput('Passwort für neu@example.com wurde neu gesetzt.')
            ->assertSuccessful();

        $user = User::sole();
        $this->assertSame('Carmen', $user->name);
        $this->assertTrue(Hash::check('anders456', $user->password));

        $this->artisan('tageskram:user', ['email' => 'neu@example.com'])
            ->expectsQuestion('Passwort (mind. 8 Zeichen)', 'kurz')
            ->expectsQuestion('Passwort wiederholen', 'kurz')
            ->assertFailed();
    }
}
