<?php

declare(strict_types=1);

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders the customized filament login page following design system v2', function (): void {
    $this->get(route('filament.admin.auth.login'))
        ->assertOk()
        ->assertSee('Masuk ke Panel Admin')
        ->assertSee('Kembali ke situs utama')
        ->assertSee('bj-login-accent')
        ->assertSee('Plus Jakarta Sans')
        ->assertSee('#4f5bd5')
        ->assertSee('logo-baharsyah-jelajah.webp');
});

it('authenticates a valid user via the custom filament login page', function (): void {
    $user = User::factory()->create([
        'email' => 'admin@baharsyahjelajah.com',
        'password' => 'secret-password',
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $user->email,
            'password' => 'secret-password',
            'remember' => true,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials on the custom filament login page', function (): void {
    $user = User::factory()->create([
        'password' => 'secret-password',
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});
