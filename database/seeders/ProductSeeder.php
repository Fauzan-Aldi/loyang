<?php

namespace Database\Seeders;

use App\Enums\Product\ProductFieldsEnum;
use App\Enums\Product\ProductStatusEnum;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\UnitType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('database/data/products.json');
        if (!File::exists($jsonPath)) {
            $this->command->error('products.json not found!');
            return;
        }

        // Ensure default image exists in storage/app/public/products/default.jpg
        $imageName = 'default.jpg';
        $imagePath = 'products/' . $imageName;
        if (!Storage::disk('public')->exists($imagePath)) {
            try {
                // Download a nice cake placeholder image
                $response = Http::get("https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=500");
                if ($response->successful()) {
                    Storage::disk('public')->put($imagePath, $response->body());
                } else {
                    // Fallback empty file if request fails
                    Storage::disk('public')->put($imagePath, '');
                }
            } catch (\Exception $e) {
                Storage::disk('public')->put($imagePath, '');
            }
        }

        $products = json_decode(File::get($jsonPath), true);
        $categories = Category::all()->pluck('id', 'name');
        $unitType = UnitType::where('symbol', 'p')->first() ?? UnitType::first();
        $supplier = Supplier::first();

        $productsPayload = [];
        foreach ($products as $p) {
            $categoryId = $categories[$p['category']] ?? Category::first()?->id;

            $productsPayload[] = [
                ProductFieldsEnum::CATEGORY_ID->value    => $categoryId,
                ProductFieldsEnum::SUPPLIER_ID->value    => $supplier?->id,
                ProductFieldsEnum::NAME->value           => $p['name'],
                ProductFieldsEnum::PRODUCT_NUMBER->value => 'P-' . Str::random(5),
                ProductFieldsEnum::DESCRIPTION->value    => 'Seeded product ' . $p['name'],
                ProductFieldsEnum::PRODUCT_CODE->value   => Str::random(3),
                ProductFieldsEnum::ROOT->value           => Str::random(3),
                ProductFieldsEnum::BUYING_PRICE->value   => $p['buying_price'],
                ProductFieldsEnum::SELLING_PRICE->value  => $p['selling_price'],
                'selling_price_half'                     => $p['selling_price_half'],
                ProductFieldsEnum::BUYING_DATE->value    => fake()->date,
                ProductFieldsEnum::UNIT_TYPE_ID->value   => $unitType?->id,
                ProductFieldsEnum::QUANTITY->value       => 0, // Will be updated based on branch sum
                ProductFieldsEnum::PHOTO->value          => $imageName,
                ProductFieldsEnum::STATUS->value         => ProductStatusEnum::ACTIVE->value,
                ProductFieldsEnum::CREATED_AT->value     => now(),
                'updated_at'                             => now(),
            ];
        }

        Product::insert($productsPayload);

        // Populate initial branch stock for all seeded products
        $branches = \App\Models\Branch::all();
        $allProducts = Product::all();
        $branchProductPayload = [];
        $movementPayload = [];

        foreach ($allProducts as $product) {
            foreach ($branches as $branch) {
                // Set initial stock to 0.0 for a clean state
                $qty = 0.0;
                
                $branchProductPayload[] = [
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $movementPayload[] = [
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'type' => 'adjustment',
                    'notes' => 'Seeded branch initial stock',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        \Illuminate\Support\Facades\DB::table('branch_product')->insert($branchProductPayload);
        \Illuminate\Support\Facades\DB::table('stock_movements')->insert($movementPayload);

        // Update global product quantity to match sum of branch stock
        foreach ($allProducts as $product) {
            $totalQty = \Illuminate\Support\Facades\DB::table('branch_product')
                ->where('product_id', $product->id)
                ->sum('quantity');
            $product->update(['quantity' => $totalQty]);
        }
    }
}
