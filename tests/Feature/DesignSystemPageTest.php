<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns 404 for the design system page when environment is not local', function (): void {
    $this->get(route('design-system.index'))
        ->assertNotFound();
});

it('renders sans-serif design system v2.0 with both logos and tabler icons in local environment', function (): void {
    app()->detectEnvironment(fn (): string => 'local');

    $response = $this->get(route('design-system.index'));

    $response->assertOk()
        ->assertSee('Design System v2.0')
        ->assertSee('Plus Jakarta Sans')
        ->assertDontSee('Fraunces')
        ->assertDontSee('Trip.com')
        ->assertSee('Anti-Eyebrow')
        ->assertSee('Cognitive Overload')
        ->assertSee('logo-baharsyah-jelajah.png')
        ->assertSee('logo-baharsyah-jelajah-umrah.png')
        ->assertSee('secondnetwork/blade-tabler-icons')
        ->assertSee('<svg', false);
});
