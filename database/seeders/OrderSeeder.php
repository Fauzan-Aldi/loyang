<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use App\Enums\Order\OrderFieldsEnum;
use App\Enums\OrderItem\OrderItemFieldsEnum;
use App\Enums\Transaction\TransactionFieldsEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $customers = Customer::all();
        $products = Product::all();

        if ($branches->isEmpty() || $products->isEmpty()) {
            return;
        }

        // Generate orders distributed over the last 60 days
        for ($day = 60; $day >= 0; $day--) {
            // For each day, maybe generate 0 to 2 orders per branch
            foreach ($branches as $branch) {
                $numOrders = rand(0, 2);
                for ($o = 0; $o < $numOrders; $o++) {
                    $customer = rand(0, 1) ? $customers->random() : null;
                    $orderDate = now()->subDays($day)->subHours(rand(1, 10));
                    $orderNumber = 'O-' . Str::random(5);

                    // Pick 1 to 3 random products
                    $orderProducts = $products->random(rand(1, 3));
                    $subTotal = 0;
                    $productBuyingSubtotal = 0;
                    $itemsData = [];

                    foreach ($orderProducts as $product) {
                        $size = 'whole';
                        $multiplier = 1.0;
                        
                        // Check if it's Lapis and supports half
                        if (str_starts_with($product->name, 'L.') && $product->selling_price_half) {
                            $size = rand(0, 1) ? 'half' : 'whole';
                            $multiplier = $size === 'half' ? 0.5 : 1.0;
                        }

                        $qty = rand(1, 2);
                        $deductQty = $qty * $multiplier;

                        $price = $size === 'half' ? $product->selling_price_half : $product->selling_price;
                        $subTotal += $price * $qty;
                        $productBuyingSubtotal += ($product->buying_price * $multiplier) * $qty;

                        $itemsData[] = [
                            'product' => $product,
                            'quantity' => $qty,
                            'deduct_qty' => $deductQty,
                            'size' => $size,
                        ];
                    }

                    // 10% tax
                    $taxTotal = round($subTotal * 0.10);
                    $discountTotal = 0;
                    $total = $subTotal + $taxTotal;

                    // 90% paid, 10% partial paid
                    $isFullyPaid = rand(1, 10) <= 9;
                    $paid = $isFullyPaid ? $total : round($total * 0.70);
                    $due = max($total - $paid, 0);

                    $profit = $paid - $productBuyingSubtotal - $taxTotal;
                    $loss = $profit < 0 ? abs($profit) : 0;
                    $profit = max($profit, 0);

                    $status = $due <= 0 ? 'paid' : 'partial';

                    // Insert Order
                    $order = Order::create([
                        OrderFieldsEnum::CUSTOMER_ID->value => $customer?->id,
                        OrderFieldsEnum::ORDER_NUMBER->value => $orderNumber,
                        OrderFieldsEnum::SUB_TOTAL->value => $subTotal,
                        OrderFieldsEnum::TAX_TOTAL->value => $taxTotal,
                        OrderFieldsEnum::DISCOUNT_TOTAL->value => $discountTotal,
                        OrderFieldsEnum::TOTAL->value => $total,
                        OrderFieldsEnum::PAID->value => $paid,
                        OrderFieldsEnum::DUE->value => $due,
                        OrderFieldsEnum::PROFIT->value => $profit,
                        OrderFieldsEnum::LOSS->value => $loss,
                        OrderFieldsEnum::STATUS->value => $status,
                        'branch_id' => $branch->id,
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);

                    // Insert Order Items and update stock
                    foreach ($itemsData as $item) {
                        OrderItem::create([
                            OrderItemFieldsEnum::ORDER_ID->value => $order->id,
                            OrderItemFieldsEnum::PRODUCT_ID->value => $item['product']->id,
                            OrderItemFieldsEnum::PRODUCT_JSON->value => $item['product']->toArray(),
                            OrderItemFieldsEnum::QUANTITY->value => $item['quantity'],
                            'size' => $item['size'],
                            'created_at' => $orderDate,
                            'updated_at' => $orderDate,
                        ]);

                        // Decrement branch stock pivot
                        DB::table('branch_product')
                            ->where('branch_id', $branch->id)
                            ->where('product_id', $item['product']->id)
                            ->decrement('quantity', $item['deduct_qty']);

                        // Decrement global product stock
                        DB::table('products')
                            ->where('id', $item['product']->id)
                            ->decrement('quantity', $item['deduct_qty']);

                        // Log stock movement
                        DB::table('stock_movements')->insert([
                            'branch_id' => $branch->id,
                            'product_id' => $item['product']->id,
                            'quantity' => -$item['deduct_qty'],
                            'type' => 'sale',
                            'reference_id' => $order->id,
                            'notes' => 'Sale checkout (Order #' . $orderNumber . ')',
                            'created_at' => $orderDate,
                            'updated_at' => $orderDate,
                        ]);
                    }

                    // Insert Transaction
                    Transaction::create([
                        TransactionFieldsEnum::ORDER_ID->value => $order->id,
                        TransactionFieldsEnum::TRANSACTION_NUMBER->value => 'TX-' . strtoupper(Str::random(6)),
                        TransactionFieldsEnum::AMOUNT->value => $paid,
                        TransactionFieldsEnum::PAID_THROUGH->value => rand(0, 1) ? 'cash' : 'bank',
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);
                }
            }
        }
    }
}
