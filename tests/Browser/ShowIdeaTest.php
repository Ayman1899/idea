<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\get;

it('Requires Authentication', function () {
    
    $idea = Idea::factory()->create();

    get(route('idea.show', $idea))->assertRedirect('/login'); //could use also assertRedirectToRoute() but would require a named route

});

it('Requires Authorization', function () {

    $user = User::factory()->create();

    $this->actingAs($user);

    $idea = Idea::factory()->create();

    get(route('idea.show', $idea))->assertForbidden();

});