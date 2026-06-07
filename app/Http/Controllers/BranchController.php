<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BranchController extends Controller
{
    public function index(): Response
    {
        $branches = Branch::withCount('users')->get();

        return Inertia::render('Branch/Index', [
            'branches' => $branches
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
        ]);

        Branch::create($validated);

        return redirect()->route('branches.index')->with('flash', [
            'message' => 'Branch created successfully.'
        ]);
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
        ]);

        $branch->update($validated);

        return redirect()->route('branches.index')->with('flash', [
            'message' => 'Branch updated successfully.'
        ]);
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        if ($branch->users()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has assigned users.'
            ]);
        }

        if ($branch->employees()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has assigned employees.'
            ]);
        }

        if ($branch->orders()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has transactions/orders associated with it.'
            ]);
        }

        if ($branch->transfersFrom()->exists() || $branch->transfersTo()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has stock transfers associated with it.'
            ]);
        }

        if ($branch->purchases()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has purchase transactions.'
            ]);
        }

        if ($branch->expenses()->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it has expense records.'
            ]);
        }

        if ($branch->products()->where('quantity', '>', 0)->exists()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Cannot delete branch because it still has stock items.'
            ]);
        }

        // Safe to delete
        $branch->products()->detach();
        $branch->delete();

        return redirect()->route('branches.index')->with('flash', [
            'message' => 'Branch deleted successfully.'
        ]);
    }
}
