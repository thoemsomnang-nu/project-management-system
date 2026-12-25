<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when visiting projects', function () {
    $this->get(route('projects.index'))
        ->assertRedirect(route('login'));
});

test('login page renders cleanly for guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Sign in to Project Management System')
        ->assertDontSee('Demo accounts');
});

test('active user can log in and is redirected to projects', function () {
    $user = User::factory()->developer()->create([
        'email' => 'dev@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'dev@example.com',
        'password' => 'password',
    ])
        ->assertRedirect(route('projects.index'));

    $this->assertAuthenticatedAs($user);
});

test('user cannot log in with an invalid password', function () {
    User::factory()->developer()->create([
        'email' => 'dev@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'dev@example.com',
        'password' => 'wrong-password',
    ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('inactive user cannot log in', function () {
    User::factory()->developer()->inactive()->create([
        'email' => 'inactive@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'inactive@example.com',
        'password' => 'password',
    ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('authenticated user can log out', function () {
    $user = User::factory()->developer()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
