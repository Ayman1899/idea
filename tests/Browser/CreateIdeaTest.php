<?php

use App\Models\User;


it('creates a new idea', function () {
    $this->actingAs($user = User::factory()->create());
    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some Example Test')
        ->click('@button-status-in_progress')
        ->fill('description', 'An example description')
        ->fill('@new-step', 'Do A Thing')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'Do Another Thing')
        ->click('@submit-new-step-button')
        ->fill('@new-link', 'https://www.laracasts.com')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'https://www.laravel.com')
        ->click('@submit-new-link-button')
        ->click('@submit-idea-button')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some Example Test',
        'status' => 'in_progress',
        'description' => 'An example description',
        'links' => ['https://www.laracasts.com', 'https://www.laravel.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});
