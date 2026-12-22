<?php

use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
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

test('every demo recipe has a stored photo, except the private ones without a matching photo', function () {
    $withoutPhoto = Recipe::whereNull('photo_path')->orderBy('title')->pluck('title')->all();

    expect($withoutPhoto)->toBe([
        'Meal Prep Chicken Bowl',
        'My Secret Chocolate Cake',
        'Personal Protein Smoothie',
        'Quick Garlic Noodles',
    ]);

    foreach (Recipe::whereNotNull('photo_path')->get() as $recipe) {
        Storage::disk('public')->assertExists($recipe->photo_path);
    }
});

test('every demo photo file belongs to a recipe and is credited', function () {
    $files = array_map('basename', glob(database_path('seeders/photos/*.jpg')));
    $used = Recipe::whereNotNull('photo_path')->pluck('photo_path')->map(fn ($path) => basename($path))->sort()->values()->all();

    preg_match_all('/^\| `([^`]+\.jpg)`/m', file_get_contents(database_path('seeders/photos/CREDITS.md')), $credits);

    expect($used)->toBe($files);
    expect(collect($credits[1])->sort()->values()->all())->toBe($files);
});

test('demo users have real-looking names and recipes are dated after their author signed up', function () {
    $demoUsers = User::where('email', 'like', '%@getcooked.test')->get();

    expect($demoUsers)->toHaveCount(14);
    expect($demoUsers->pluck('name')->unique())->toHaveCount(14);
    expect($demoUsers->pluck('name')->filter(fn ($name) => preg_match('/\d|user|admin|private|test/i', $name)))->toBeEmpty();

    foreach (Recipe::with('user')->get() as $recipe) {
        expect($recipe->created_at->gt($recipe->user->created_at))->toBeTrue("{$recipe->title} predates its author");
        expect($recipe->created_at->isPast())->toBeTrue("{$recipe->title} is dated in the future");
        expect($recipe->updated_at->eq($recipe->created_at))->toBeTrue("{$recipe->title} looks edited after it was submitted");
    }

    $pendingDates = Recipe::where('status', 'pending')->pluck('updated_at');
    expect($pendingDates->unique())->toHaveCount($pendingDates->count());
    expect($pendingDates->min()->gt(now()->subDays(3)))->toBeTrue();
});

test('a failed photo copy stops the seeder and leaves no half-filled database', function () {
    Recipe::query()->delete();
    User::query()->delete();
    Storage::shouldReceive('disk->put')->andReturn(false);

    expect(fn () => $this->seed(DatabaseSeeder::class))->toThrow(RuntimeException::class, 'Could not store demo photo');
    expect(User::count())->toBe(0);
    expect(Recipe::count())->toBe(0);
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
