<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $suppliers = Supplier::all();
        $products = Product::all();
        $adminUser = User::where('role', 'pusat')->first();

        if ($branches->isEmpty() || $suppliers->isEmpty() || $products->isEmpty()) {
            return;
        }

        // We make 2 purchases per branch
        foreach ($branches as $branch) {
            for ($i = 1; $i <= 2; $i++) {
                $supplier = $suppliers->random();
                $purchaseProducts = $products->random(rand(2, 4));

                $totalAmount = 0;
                $itemsData = [];

                foreach ($purchaseProducts as $product) {
                    $qty = rand(10, 30);
                    $unitPrice = $product->buying_price;
                    $subTotal = $qty * $unitPrice;
                    $totalAmount += $subTotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                    ];
                }

                $paidAmount = $totalAmount; // fully paid
                $dueAmount = 0;
                $status = 'paid';

                $purchaseNumber = 'PCH-' . strtoupper(Str::random(6));

                // Create Purchase
                $purchase = Purchase::create([
                    'supplier_id' => $supplier->id,
                    'branch_id' => $branch->id,
                    'purchase_number' => $purchaseNumber,
                    'purchase_date' => now()->subDays(rand(5, 30)),
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'due_amount' => $dueAmount,
                    'status' => $status,
                    'created_by' => $adminUser?->id,
                ]);

                // Create Purchase Items & Increment Stock
                foreach ($itemsData as $item) {
                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                    ]);

                    // Increment branch stock pivot
                    $pivot = \Illuminate\Support\Facades\DB::table('branch_product')
                        ->where('branch_id', $branch->id)
                        ->where('product_id', $item['product_id'])
                        ->first();

                    if (!$pivot) {
                        \Illuminate\Support\Facades\DB::table('branch_product')->insert([
                            'branch_id' => $branch->id,
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    } else {
                        \Illuminate\Support\Facades\DB::table('branch_product')
                            ->where('branch_id', $branch->id)
                            ->where('product_id', $item['product_id'])
                            ->increment('quantity', $item['quantity']);
                    }

                    // Log stock movement
                    \Illuminate\Support\Facades\DB::table('stock_movements')->insert([
                        'branch_id' => $branch->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'notes' => 'Supplier purchase (Seeder #' . $purchaseNumber . ')',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                // Create Payment
                SupplierPayment::create([
                    'purchase_id' => $purchase->id,
                    'payment_date' => $purchase->purchase_date,
                    'amount' => $paidAmount,
                    'payment_method' => 'cash',
                    'note' => 'Initial payment (Seeder)',
                ]);
            }
        }
    }
}
