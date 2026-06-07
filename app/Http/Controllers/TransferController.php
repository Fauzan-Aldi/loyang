<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Transfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class TransferController extends Controller
{
    public function index(): Response
    {
        $branchId = auth()->user()?->branch_id;

        $query = Transfer::with(['fromBranch', 'toBranch', 'product', 'user']);

        if ($branchId) {
            $query->where(function ($q) use ($branchId) {
                $q->where('from_branch_id', $branchId)
                  ->orWhere('to_branch_id', $branchId);
            });
        }

        $transfers = $query->latest()->paginate(15);
        $branches = Branch::all();
        
        $branchId = auth()->user()?->branch_id;
        $productQuery = Product::query();
        if ($branchId) {
            $productQuery->leftJoin('branch_product', function ($join) use ($branchId) {
                $join->on('products.id', '=', 'branch_product.product_id')
                     ->where('branch_product.branch_id', '=', $branchId);
            })
            ->select('products.*', DB::raw('COALESCE(branch_product.quantity, 0) as quantity'));
        }
        $products = $productQuery->get();

        return Inertia::render('Transfer/Index', [
            'transfers' => $transfers,
            'branches' => $branches,
            'products' => $products
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_branch_id' => 'required|exists:branches,id',
            'to_branch_id' => 'required|exists:branches,id|different:from_branch_id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        // Enforce that branch users can only transfer from their own branch
        $user = auth()->user();
        if ($user?->branch_id && (int)$validated['from_branch_id'] !== (int)$user->branch_id) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'You can only transfer stock from your own branch.'
            ]);
        }

        // Check if from_branch has enough stock
        $senderPivot = DB::table('branch_product')
            ->where('branch_id', $validated['from_branch_id'])
            ->where('product_id', $validated['product_id'])
            ->first();

        $senderStock = $senderPivot ? (double)$senderPivot->quantity : 0.0;
        if ($senderStock < (double)$validated['quantity']) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Sender branch does not have enough stock. Available: ' . $senderStock
            ]);
        }

        Transfer::create([
            'from_branch_id' => $validated['from_branch_id'],
            'to_branch_id' => $validated['to_branch_id'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'status' => 'pending',
            'user_id' => auth()->id(),
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('transfers.index')->with('flash', [
            'message' => 'Stock transfer request created successfully.'
        ]);
    }

    public function approve(Transfer $transfer): RedirectResponse
    {
        if (auth()->user()?->role !== 'pusat') {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Only Pusat admin can approve stock transfers.'
            ]);
        }

        if ($transfer->status !== 'pending') {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'This transfer has already been processed.'
            ]);
        }

        try {
            DB::beginTransaction();

            // 1. Verify sender stock again
            $senderPivot = DB::table('branch_product')
                ->where('branch_id', $transfer->from_branch_id)
                ->where('product_id', $transfer->product_id)
                ->first();

            $senderStock = $senderPivot ? (double)$senderPivot->quantity : 0.0;
            if ($senderStock < (double)$transfer->quantity) {
                throw new \Exception('Sender branch does not have enough stock.');
            }

            // 2. Decrement from sender
            DB::table('branch_product')
                ->where('branch_id', $transfer->from_branch_id)
                ->where('product_id', $transfer->product_id)
                ->decrement('quantity', $transfer->quantity);

            // 3. Increment receiver (create pivot if doesn't exist)
            $receiverPivot = DB::table('branch_product')
                ->where('branch_id', $transfer->to_branch_id)
                ->where('product_id', $transfer->product_id)
                ->first();

            if (!$receiverPivot) {
                DB::table('branch_product')->insert([
                    'branch_id' => $transfer->to_branch_id,
                    'product_id' => $transfer->product_id,
                    'quantity' => $transfer->quantity,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                DB::table('branch_product')
                    ->where('branch_id', $transfer->to_branch_id)
                    ->where('product_id', $transfer->product_id)
                    ->increment('quantity', $transfer->quantity);
            }

            // 4. Log stock movements
            // Sender: Outflow
            DB::table('stock_movements')->insert([
                'branch_id' => $transfer->from_branch_id,
                'product_id' => $transfer->product_id,
                'quantity' => -$transfer->quantity,
                'type' => 'transfer_out',
                'reference_id' => $transfer->id,
                'notes' => 'Stock transfer to ' . $transfer->toBranch->name,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Receiver: Inflow
            DB::table('stock_movements')->insert([
                'branch_id' => $transfer->to_branch_id,
                'product_id' => $transfer->product_id,
                'quantity' => $transfer->quantity,
                'type' => 'transfer_in',
                'reference_id' => $transfer->id,
                'notes' => 'Stock transfer from ' . $transfer->fromBranch->name,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // 5. Approve transfer
            $transfer->update(['status' => 'approved']);

            DB::commit();

            return redirect()->route('transfers.index')->with('flash', [
                'message' => 'Stock transfer approved and executed successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Failed to approve transfer: ' . $e->getMessage()
            ]);
        }
    }

    public function reject(Transfer $transfer): RedirectResponse
    {
        if (auth()->user()?->role !== 'pusat') {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Only Pusat admin can reject stock transfers.'
            ]);
        }

        if ($transfer->status !== 'pending') {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'This transfer has already been processed.'
            ]);
        }

        $transfer->update(['status' => 'rejected']);

        return redirect()->route('transfers.index')->with('flash', [
            'message' => 'Stock transfer request rejected.'
        ]);
    }
}
