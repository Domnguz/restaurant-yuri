<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.mesero.pedidos.index', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('a second device cannot login with the same account while an active session exists', function () {
    $user = User::factory()->create([
        'role' => 'mesero',
        'active_session_id' => 'sesion-celular-1',
        'session_expires_at' => now()->addMinutes(15),
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();

    // Una vez que se cierra o libera la sesión del primer dispositivo, ya puede ingresar
    $user->clearActiveSession();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.mesero.pedidos.index', absolute: false));

    $this->assertAuthenticatedAs($user);
});
