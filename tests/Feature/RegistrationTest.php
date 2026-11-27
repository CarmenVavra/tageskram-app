<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected bool $signIn = false;

    /** @return array<string, string> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => '  Carmen  ',
            'email' => 'Carmen@Example.com',
            'password' => 'geheim123',
            'password_confirmation' => 'geheim123',
        ], $overrides);
    }

    public function test_registration_page_renders(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Konto erstellen')
            ->assertSee('name="_token"', false)
            ->assertSee(route('legal.privacy'), false);
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        Event::fake([Registered::class]);

        $this->post(route('register.store'), $this->payload())
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('toast.message', 'Willkommen bei Tageskram!');

        $user = User::sole();
        $this->assertSame('Carmen', $user->name);
        $this->assertSame('carmen@example.com', $user->email);
        $this->assertTrue(Hash::check('geheim123', $user->password));
        $this->assertAuthenticatedAs($user);
        Event::assertDispatched(Registered::class);

        // Neues Konto startet leer
        $this->get(route('dashboard'))->assertOk()->assertSee('Die Einkaufsliste ist leer.');
    }

    public function test_registration_validates_with_german_messages(): void
    {
        User::factory()->create(['email' => 'carmen@example.com']);

        $this->post(route('register.store'), $this->payload(['password_confirmation' => 'anders123']))
            ->assertSessionHasErrors([
                'email' => 'Mit dieser E-Mail-Adresse gibt es bereits ein Konto.',
                'password' => 'Die Passwörter stimmen nicht überein.',
            ]);

        $this->post(route('register.store'), ['name' => '', 'email' => 'kein-mail', 'password' => 'kurz', 'password_confirmation' => 'kurz'])
            ->assertSessionHasErrors([
                'name' => 'Bitte deinen Namen eingeben.',
                'email' => 'Bitte eine gültige E-Mail-Adresse eingeben.',
                'password' => 'Das Passwort muss mindestens 8 Zeichen lang sein.',
            ]);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_registration_can_be_disabled(): void
    {
        config(['tageskram.registration' => false]);

        $this->get(route('register'))->assertNotFound();
        $this->post(route('register.store'), $this->payload())->assertForbidden();
        $this->get(route('login'))->assertOk()->assertDontSee('Jetzt registrieren');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_logged_in_user_cannot_open_registration(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }
}
