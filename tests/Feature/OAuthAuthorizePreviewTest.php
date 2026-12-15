<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns 404 for the oauth authorize preview when environment is not local', function (): void {
    $this->get(route('preview.oauth-authorize'))
        ->assertNotFound();
});

it('renders the oauth authorize preview in local environment', function (): void {
    app()->detectEnvironment(fn (): string => 'local');

    $this->get(route('preview.oauth-authorize'))
        ->assertOk()
        ->assertSee('Otorisasi Aplikasi')
        ->assertSee('Baharsyah AI Assistant')
        ->assertSee('Raka Haikal')
        ->assertSee('tours:read')
        ->assertSee('<svg', false);
});
