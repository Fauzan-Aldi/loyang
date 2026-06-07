<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $products = Product::all();
        $adminUser = User::where('role', 'pusat')->first();

        if ($branches->count() < 2 || $products->isEmpty()) {
            return;
        }

        // We will seed 3 transfers: 1 pending, 1 rejected, 1 approved
        $fromBranch = $branches->first();
        $toBranch = $branches->last();
        $product = $products->random();
        
        // 1. Pending Transfer
        Transfer::create([
            'from_branch_id' => $fromBranch->id,
            'to_branch_id' => $toBranch->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'status' => 'pending',
            'user_id' => $adminUser?->id,
            'notes' => 'Transfer stock request (Seeder Pending)',
        ]);

        // 2. Rejected Transfer
        Transfer::create([
            'from_branch_id' => $fromBranch->id,
            'to_branch_id' => $toBranch->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'status' => 'rejected',
            'user_id' => $adminUser?->id,
            'notes' => 'Transfer stock request (Seeder Rejected)',
        ]);

        // 3. Approved Transfer (requires adjusting branch stock)
        $qty = 5;
        $approvedTransfer = Transfer::create([
            'from_branch_id' => $fromBranch->id,
            'to_branch_id' => $toBranch->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'status' => 'approved',
            'user_id' => $adminUser?->id,
            'notes' => 'Transfer stock request (Seeder Approved)',
        ]);

        // Adjust sender branch stock
        DB::table('branch_product')
            ->where('branch_id', $fromBranch->id)
            ->where('product_id', $product->id)
            ->decrement('quantity', $qty);

        // Adjust receiver branch stock
        $receiverPivot = DB::table('branch_product')
            ->where('branch_id', $toBranch->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$receiverPivot) {
            DB::table('branch_product')->insert([
                'branch_id' => $toBranch->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } else {
            DB::table('branch_product')
                ->where('branch_id', $toBranch->id)
                ->where('product_id', $product->id)
                ->increment('quantity', $qty);
        }

        // Insert stock movements logs for Approved Transfer
        // Outflow
        DB::table('stock_movements')->insert([
            'branch_id' => $fromBranch->id,
            'product_id' => $product->id,
            'quantity' => -$qty,
            'type' => 'transfer_out',
            'reference_id' => $approvedTransfer->id,
            'notes' => 'Stock transfer to ' . $toBranch->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Inflow
        DB::table('stock_movements')->insert([
            'branch_id' => $toBranch->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'type' => 'transfer_in',
            'reference_id' => $approvedTransfer->id,
            'notes' => 'Stock transfer from ' . $fromBranch->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
