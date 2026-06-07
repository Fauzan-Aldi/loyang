<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PurchaseController extends Controller
{
    public function index(): Response
    {
        $branchId = auth()->user()?->branch_id;

        $query = Purchase::with(['supplier', 'branch', 'creator']);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $purchases = $query->latest()->paginate(15);
        $suppliers = Supplier::all();
        $branches = Branch::all();
        $products = Product::all();

        return Inertia::render('Purchase/Index', [
            'purchases' => $purchases,
            'suppliers' => $suppliers,
            'branches' => $branches,
            'products' => $products
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'branch_id' => 'required|exists:branches,id',
            'purchase_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $paidAmount = $validated['paid_amount'];
            $dueAmount = max($totalAmount - $paidAmount, 0);

            $status = 'unpaid';
            if ($paidAmount >= $totalAmount) {
                $status = 'paid';
            } elseif ($paidAmount > 0) {
                $status = 'partial';
            }

            $purchaseNumber = null;
            $maxAttempts = 10;
            for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
                $candidate = 'PCH-' . strtoupper(Str::random(6));
                if (!Purchase::where('purchase_number', $candidate)->exists()) {
                    $purchaseNumber = $candidate;
                    break;
                }
            }

            if (!$purchaseNumber) {
                throw new \Exception('Failed to generate a unique purchase number.');
            }

            // Create purchase
            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'branch_id' => $validated['branch_id'],
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'status' => $status,
                'created_by' => auth()->id(),
            ]);

            // Add payment if any
            if ($paidAmount > 0) {
                SupplierPayment::create([
                    'purchase_id' => $purchase->id,
                    'payment_date' => $validated['purchase_date'],
                    'amount' => $paidAmount,
                    'payment_method' => $validated['payment_method'],
                    'note' => $validated['note'] ?? 'Initial payment',
                ]);
            }

            // Create purchase items, increment stock and log stock movements
            foreach ($validated['items'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                // Increment branch stock
                $pivot = DB::table('branch_product')
                    ->where('branch_id', $validated['branch_id'])
                    ->where('product_id', $item['product_id'])
                    ->first();

                if (!$pivot) {
                    DB::table('branch_product')->insert([
                        'branch_id' => $validated['branch_id'],
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    DB::table('branch_product')
                        ->where('branch_id', $validated['branch_id'])
                        ->where('product_id', $item['product_id'])
                        ->increment('quantity', $item['quantity']);
                }

                // Log stock movement
                DB::table('stock_movements')->insert([
                    'branch_id' => $validated['branch_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'Supplier purchase (Invoice #' . $purchaseNumber . ')',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            return redirect()->route('purchases.index')->with('flash', [
                'message' => 'Purchase recorded successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Failed to record purchase: ' . $e->getMessage()
            ]);
        }
    }

    public function addPayment(Request $request, Purchase $purchase): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'note' => 'nullable|string',
        ]);

        if ($purchase->due_amount <= 0) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'This purchase is already fully paid.'
            ]);
        }

        $payAmount = min($validated['amount'], $purchase->due_amount);

        try {
            DB::beginTransaction();

            SupplierPayment::create([
                'purchase_id' => $purchase->id,
                'payment_date' => $validated['payment_date'],
                'amount' => $payAmount,
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'],
            ]);

            $newPaid = $purchase->paid_amount + $payAmount;
            $newDue = max($purchase->total_amount - $newPaid, 0);

            $newStatus = 'unpaid';
            if ($newPaid >= $purchase->total_amount) {
                $newStatus = 'paid';
            } elseif ($newPaid > 0) {
                $newStatus = 'partial';
            }

            $purchase->update([
                'paid_amount' => $newPaid,
                'due_amount' => $newDue,
                'status' => $newStatus,
            ]);

            DB::commit();

            return redirect()->route('purchases.index')->with('flash', [
                'message' => 'Payment of ' . $payAmount . ' added successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Failed to add payment: ' . $e->getMessage()
            ]);
        }
    }
}
