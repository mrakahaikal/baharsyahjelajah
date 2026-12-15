<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the contact page with design system v2.0 and tabler icons', function (string $locale): void {
    $response = $this->get(route('contact.index', ['locale' => $locale]));

    $response->assertOk()
        ->assertSee('id="trip-tab"', false)
        ->assertSee('id="b2b-tab"', false)
        ->assertSee('id="partnership-type"', false)
        ->assertSee('appearance-none', false)
        ->assertSee('<svg', false);
})->with([
    'Indonesian' => ['id'],
    'English' => ['en'],
]);
