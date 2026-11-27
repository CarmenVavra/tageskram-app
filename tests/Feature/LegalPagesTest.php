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
        config(['legal.company' => 'Muster GmbH', 'legal.vat_id' => 'ATU12345678']);

        $this->get(route('legal.imprint'))
            ->assertOk()
            ->assertSee('Impressum')
            ->assertSee('Muster GmbH')
            ->assertSee('ATU12345678');
    }

    public function test_privacy_page_is_available(): void
    {
        config(['legal.hoster' => 'Test Hosting AG']);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Datenschutzerklärung')
            ->assertSee('Test Hosting AG');
    }

    public function test_no_external_fonts_are_loaded(): void
    {
        $this->get(route('legal.imprint'))
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('fonts.bunny.net');
    }
}
