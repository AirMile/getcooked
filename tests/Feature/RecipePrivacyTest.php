<?php

use App\Models\Recipe;
use App\Models\User;

test('unverified owner cannot publish a private recipe without approval', function () {
    $user = User::factory()->create();
    $recipe = Recipe::factory()->private()->for($user)->create();

    $this->actingAs($user)
        ->from(route('recipes.edit', $recipe))
        ->followingRedirects()
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertOk()
        ->assertSee('Recipe submitted for approval!');

    expect($recipe->fresh()->status)->toBe('pending');
});

test('unverified owner cannot use the toggle to queue a second recipe', function () {
    $user = User::factory()->create();
    Recipe::factory()->pending()->for($user)->create();
    $recipe = Recipe::factory()->private()->for($user)->create();

    $this->actingAs($user)
        ->from(route('recipes.edit', $recipe))
        ->followingRedirects()
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertOk()
        ->assertSee('You must wait for your first recipe to be approved');

    expect($recipe->fresh()->status)->toBe('private');
});

test('verified owner can publish a private recipe directly', function () {
    $user = User::factory()->create();
    $user->forceFill(['is_verified' => true])->save();
    $recipe = Recipe::factory()->private()->for($user)->create();

    $this->actingAs($user)
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertSessionHas('success', 'Recipe is now public');

    expect($recipe->fresh()->status)->toBe('approved');
});

test('owner can make an approved recipe private', function () {
    $user = User::factory()->create();
    $recipe = Recipe::factory()->for($user)->create(['status' => 'approved']);

    $this->actingAs($user)
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertSessionHas('success', 'Recipe is now private');

    expect($recipe->fresh()->status)->toBe('private');
});

test('toggle does not change a rejected recipe', function () {
    $user = User::factory()->create();
    $recipe = Recipe::factory()->for($user)->create(['status' => 'rejected']);

    $this->actingAs($user)
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertSessionHas('error');

    expect($recipe->fresh()->status)->toBe('rejected');
});

test('other users cannot toggle a recipe', function () {
    $recipe = Recipe::factory()->private()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('recipes.toggle-privacy', $recipe))
        ->assertForbidden();

    expect($recipe->fresh()->status)->toBe('private');
});

test('admin can still publish a private recipe from the admin panel', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $recipe = Recipe::factory()->private()->create();

    $this->actingAs($admin)
        ->post(route('admin.recipes.toggle-privacy', $recipe))
        ->assertOk();

    expect($recipe->fresh()->status)->toBe('approved');
});

test('edit page offers the toggle that matches the recipe status', function (string $status, ?string $label) {
    $user = User::factory()->create();
    $recipe = Recipe::factory()->for($user)->create(['status' => $status]);

    $response = $this->actingAs($user)->get(route('recipes.edit', $recipe))->assertOk();

    foreach (['Make Public', 'Make Private'] as $option) {
        $option === $label ? $response->assertSee($option) : $response->assertDontSee($option);
    }
})->with([
    ['private', 'Make Public'],
    ['approved', 'Make Private'],
    ['rejected', null],
]);
