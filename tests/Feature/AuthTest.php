<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest accessing root or protected pages is redirected to login', function () {
    $this->get('/')->assertRedirect(route('auth.login'));
    $this->get(route('dashboard.index'))->assertRedirect(route('auth.login'));
    $this->get(route('product-category.index'))->assertRedirect(route('auth.login'));
    $this->get(route('product.index'))->assertRedirect(route('auth.login'));
});

test('login page renders successfully for guest', function () {
    $this->get(route('auth.login'))
        ->assertOk()
        ->assertSee('Selamat Datang')
        ->assertSee('Username / Email / No. HP');
});

test('authenticated user visiting login is redirected to dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('auth.login'))
        ->assertRedirect(route('dashboard.index'));
});

test('user can login with username email or phone', function (string $field, string $identifier) {
    $user = User::factory()->create([
        'username' => 'admin_test',
        'email' => 'admin@example.test',
        'phone' => '081234567890',
        'password' => '12345678',
    ]);

    $this->post(route('auth.authenticate'), [
        'username' => $identifier,
        'password' => '12345678',
    ])->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->last_login_at)->not->toBeNull();
})->with([
    'username' => ['username', 'admin_test'],
    'email' => ['email', 'admin@example.test'],
    'phone' => ['phone', '081234567890'],
]);

test('login fails with invalid credentials', function () {
    User::factory()->create([
        'username' => 'admin_test',
        'password' => '12345678',
    ]);

    $this->from(route('auth.login'))
        ->post(route('auth.authenticate'), [
            'username' => 'admin_test',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('auth.login'))
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('login validates required fields', function () {
    $this->from(route('auth.login'))
        ->post(route('auth.authenticate'), [])
        ->assertRedirect(route('auth.login'))
        ->assertSessionHasErrors(['username']);
});

test('authenticated user can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('auth.logout'))
        ->assertRedirect(route('auth.login'));

    $this->assertGuest();
});
