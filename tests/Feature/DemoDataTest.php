<?php

use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->actingAs(User::factory()->create());
});

test('demo recipes with dietary tags open without errors', function () {
    $recipes = Recipe::where('status', 'approved')->whereNotNull('dietary_tags')->get();

    expect($recipes)->not->toBeEmpty();

    foreach ($recipes as $recipe) {
        expect($recipe->dietary_tags)->toBeArray();
        $this->get(route('recipes.show', $recipe))->assertOk();
    }
});

test('browse filters find only matching demo recipes', function (array $filter, Closure $matches) {
    $approved = Recipe::where('status', 'approved')->get();
    $expected = $approved->filter($matches)->pluck('id')->sort()->values()->all();

    $found = $this->get(route('browse', $filter))->assertOk()->viewData('recipes');

    // Guard: the filter must select some recipes, but not all
    expect(count($expected))->toBeGreaterThan(0)->toBeLessThan($approved->count());
    expect($found->total())->toBe(count($expected));
    expect($found->pluck('id')->diff($expected))->toBeEmpty();
})->with([
    'meal type' => [['meal_type' => ['dinner']], fn (Recipe $r) => $r->category === 'Dinner'],
    'cuisine' => [['cuisine' => ['italian']], fn (Recipe $r) => $r->cuisine_type === 'Italian'],
    'dietary tag' => [['dietary_tags' => ['vegetarian']], fn (Recipe $r) => in_array('vegetarian', $r->dietary_tags ?? [])],
]);
