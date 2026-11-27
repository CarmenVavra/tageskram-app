<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_imprint_uses_legal_config(): void
    {
        config(['legal.name' => 'Maria Muster', 'legal.zip_city' => '1230 Wien', 'legal.email' => 'maria@example.com']);

        $this->get(route('legal.imprint'))
            ->assertOk()
            ->assertSee('Impressum')
            ->assertSeeInOrder(['Maria Muster', '1230 Wien', 'Österreich'])
            ->assertSee('mailto:maria@example.com', false)
            ->assertDontSee('UID-Nummer');
    }

    public function test_privacy_page_is_available(): void
    {
        config(['legal.hosting_provider' => 'Test Hosting AG', 'legal.supervisory_authority' => 'Test-Behörde']);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Datenschutzerklärung')
            ->assertSee('Test Hosting AG')
            ->assertSee('Test-Behörde');
    }

    public function test_no_external_fonts_are_loaded(): void
    {
        $this->get(route('legal.imprint'))
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('fonts.bunny.net');
    }
}
