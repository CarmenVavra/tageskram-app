<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Die App ist nur angemeldet nutzbar: Feature-Tests laufen standardmäßig als angemeldeter Benutzer. */
    protected bool $signIn = true;

    protected ?User $user = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $uses = class_uses_recursive(static::class);

        if ($this->signIn && (isset($uses[RefreshDatabase::class]) || isset($uses[LazilyRefreshDatabase::class]))) {
            $this->user = User::factory()->create();
            $this->actingAs($this->user);
        }
    }
}
