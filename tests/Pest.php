<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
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

expect()->extend('toBeOne', fn () => $this->toBe(1));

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

function adminUser(): User
{
    $user = User::factory()->create();
    $user->syncRoles(Role::findOrCreate('admin', 'web'));

    return $user;
}

function makeProduct(array $attributes = []): Product
{
    $category = Category::create(['name' => 'Category '.uniqid()]);
    $supplier = Supplier::create(['name' => 'Supplier '.uniqid(), 'contact_info' => 'contact']);

    $product = Product::create(array_merge([
        'name' => 'Product',
        'SKU' => 'SKU-'.uniqid(),
        'price' => 10,
        'category_id' => $category->id,
        'supplier_id' => $supplier->id,
    ], $attributes));

    Stock::create([
        'product_id' => $product->id,
        'quantity' => 10,
        'minimum_quantity' => 5,
    ]);

    return $product;
}
