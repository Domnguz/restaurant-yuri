<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk()->assertSee('Gestión de usuarios y roles');
});

test('waiter sees read-only profile and cannot modify profile, password or delete account', function () {
    $waiter = User::factory()->create(['name' => 'Yanet', 'role' => 'mesero']);

    $this->actingAs($waiter)
        ->get('/profile')
        ->assertOk()
        ->assertSee('Yanet')
        ->assertSee('Solo el Administrador puede modificar el nombre, correo electrónico, contraseña o rol')
        ->assertDontSee('Eliminar cuenta');

    $this->actingAs($waiter)
        ->patch('/profile', ['name' => 'Otro Nombre', 'email' => 'otro@example.com'])
        ->assertForbidden();

    $this->actingAs($waiter)
        ->put('/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertForbidden();

    $this->actingAs($waiter)
        ->delete('/profile', ['password' => 'password'])
        ->assertForbidden();

    expect($waiter->fresh()->name)->toBe('Yanet');
});

test('administrator can create, edit role and delete users while waiter is forbidden', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $waiter = User::factory()->create(['role' => 'mesero']);

    $this->actingAs($waiter)->get(route('admin.usuarios.index'))->assertForbidden();
    $this->actingAs($waiter)->post(route('admin.usuarios.store'), [])->assertForbidden();

    $this->actingAs($admin)
        ->post(route('admin.usuarios.store'), [
            'name' => 'Pedro Mesero',
            'email' => 'pedro@restaurantyuri.com',
            'role' => 'mesero',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
        ->assertRedirect(route('admin.usuarios.index'));

    $nuevo = User::where('email', 'pedro@restaurantyuri.com')->firstOrFail();
    expect($nuevo->role)->toBe('mesero');

    $this->actingAs($admin)
        ->put(route('admin.usuarios.update', $nuevo), [
            'name' => 'Pedro Admin',
            'email' => 'pedro@restaurantyuri.com',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertRedirect(route('admin.usuarios.index'));

    expect($nuevo->fresh()->name)->toBe('Pedro Admin')
        ->and($nuevo->fresh()->role)->toBe('admin');

    $this->actingAs($admin)
        ->delete(route('admin.usuarios.destroy', $nuevo))
        ->assertRedirect(route('admin.usuarios.index'));

    expect($nuevo->fresh())->toBeNull();
});

test('profile information can be updated by administrator', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
