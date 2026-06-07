<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\DashboardService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $service)
    {
    }

    public function __invoke()
    {
        $date = request()->input('date');
        $branchId = auth()->user()?->branch_id ?? request()->input('branch_id');

        // Parse branchId to integer if present
        if ($branchId) {
            $branchId = (int)$branchId;
        }

        $branches = Branch::all();

        return Inertia::render(
            component: 'Dashboard',
            props: [
                ...$this->service->getData($date, $branchId),
                "date" => $date ?? date("Y") . '-' . date("m"),
                "branches" => $branches,
                "selectedBranchId" => $branchId,
            ]
        );
    }
}
