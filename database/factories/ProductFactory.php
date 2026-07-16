<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $categories = ['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Alat Tulis', 'Peralatan'];

        $tenant = Tenant::first() ?? Tenant::factory()->create();
        $user = User::where('tenant_id', $tenant->id)->first();

        return [
            'tenant_id' => $tenant->id,
            'name' => fake()->words(rand(2, 4), true),
            'sku' => 'SKU-' . strtoupper(Str::random(8)),
            'category' => fake()->randomElement($categories),
            'price' => fake()->randomFloat(2, 1000, 5000000),
            'stock' => fake()->numberBetween(0, 500),
            'description' => fake()->optional()->sentence(),
            'is_active' => fake()->boolean(80),
            'created_by' => $user?->id,
        ];
    }
}
