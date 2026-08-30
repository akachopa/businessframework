<?php

use App\Models\Business;
use App\Models\Framework;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * @return array{user: User, business: Business, framework: Framework}
 */
function workspace(array $frameworkAttributes = []): array
{
    $user = User::factory()->create();
    $business = Business::factory()->create(['owner_id' => $user->id]);
    $framework = Framework::factory()->create($frameworkAttributes);

    return compact('user', 'business', 'framework');
}

/**
 * @return array<string, mixed>
 */
function swotSchema(): array
{
    $section = fn (string $key, string $label): array => [
        'key' => $key,
        'label' => $label,
        'type' => 'repeatable_statement',
        'required' => true,
    ];

    return [
        'renderer' => 'matrix_2x2',
        'sections' => [
            $section('strengths', 'Kekuatan'),
            $section('weaknesses', 'Kelemahan'),
            $section('opportunities', 'Peluang'),
            $section('threats', 'Ancaman'),
        ],
    ];
}

/**
 * @return list<array<string, mixed>>
 */
function statements(string $text): array
{
    return [[
        'id' => (string) Str::uuid(),
        'text' => $text,
        'evidence' => [],
        'importance' => 3,
        'confidence' => 3,
    ]];
}
