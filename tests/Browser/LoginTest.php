<?php

use App\Models\User;

it('Logs in a user', function () {
    $user = User::factory()->create([
        'password' => 'password123!@#',
    ]);
    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'password123!@#')
        ->click('@login-button')
        ->assertPathIs('/');
    $this->assertAuthenticated();
});

it('Logs out a user', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    visit('/')
        ->click('Log Out');
    $this->assertGuest();
});
