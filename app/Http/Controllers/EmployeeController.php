<?php

namespace App\Http\Controllers;

use App\Enums\Core\FilterFieldTypeEnum;
use App\Enums\Core\SortOrderEnum;
use App\Enums\Employee\EmployeeFiltersEnum;
use App\Enums\Employee\EmployeeSortFieldsEnum;
use App\Exceptions\EmployeeNotFoundException;
use App\Helpers\BaseHelper;
use App\Http\Requests\Employee\EmployeeCreateRequest;
use App\Http\Requests\Employee\EmployeeIndexRequest;
use App\Http\Requests\Employee\EmployeeUpdateRequest;
use App\Services\EmployeeService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $service)
    {
    }

    public function index(EmployeeIndexRequest $request)
    {
        $branchId = auth()->user()?->branch_id;
        $params = $request->validated();
        if ($branchId) {
            $params['branch_id'] = $branchId;
        }
        $params['expand'] = array_unique(array_merge($params['expand'] ?? [], ['branch']));

        if ($request->inertia == "disabled"){
            $params["sort_by"] = EmployeeSortFieldsEnum::NAME->value;
            return $this->service->getAll($params);
        }

        return Inertia::render(
            component: 'Employee/Index',
            props: [
                'employees' => $this->service->getAll($params),
                'branches'  => \App\Models\Branch::all(),
                'filters'   => [
                    EmployeeFiltersEnum::NAME->value         => [
                        'label'       => EmployeeFiltersEnum::NAME->label(),
                        'placeholder' => 'Enter name.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::NAME->value] ?? "",
                    ],
                    EmployeeFiltersEnum::EMAIL->value        => [
                        'label'       => EmployeeFiltersEnum::EMAIL->label(),
                        'placeholder' => 'Enter email.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::EMAIL->value] ?? "",
                    ],
                    EmployeeFiltersEnum::PHONE->value        => [
                        'label'       => EmployeeFiltersEnum::PHONE->label(),
                        'placeholder' => 'Enter phone.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::PHONE->value] ?? "",
                    ],
                    EmployeeFiltersEnum::NID->value          => [
                        'label'       => EmployeeFiltersEnum::NID->label(),
                        'placeholder' => 'Enter NID.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::NID->value] ?? "",
                    ],
                    EmployeeFiltersEnum::SALARY->value       => [
                        'label'       => EmployeeFiltersEnum::SALARY->label(),
                        'placeholder' => 'Enter salary.',
                        'type'        => FilterFieldTypeEnum::NUMBER_RANGE->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::SALARY->value] ?? "",
                    ],
                    EmployeeFiltersEnum::JOINING_DATE->value => [
                        'label'       => EmployeeFiltersEnum::JOINING_DATE->label(),
                        'placeholder' => 'Enter joining date.',
                        'type'        => FilterFieldTypeEnum::DATE_RANGE->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::JOINING_DATE->value] ?? "",
                    ],
                    "sort_by"                                => [
                        'label'       => 'Sort By',
                        'placeholder' => 'Select a sort field',
                        'type'        => FilterFieldTypeEnum::SELECT_STATIC->value,
                        'value'       => $request->validated()['sort_by'] ?? "",
                        'options'     => BaseHelper::convertKeyValueToLabelValueArray(EmployeeSortFieldsEnum::choices()),
                    ],
                    "sort_order"                             => [
                        'label'       => 'Sort order',
                        'placeholder' => 'Select a sort order',
                        'type'        => FilterFieldTypeEnum::SELECT_STATIC->value,
                        'value'       => $request->validated()['sort_order'] ?? "",
                        'options'     => BaseHelper::convertKeyValueToLabelValueArray(SortOrderEnum::choices()),
                    ],
                    EmployeeFiltersEnum::CREATED_AT->value   => [
                        'label'       => EmployeeFiltersEnum::CREATED_AT->label(),
                        'placeholder' => 'Enter created at.',
                        'type'        => FilterFieldTypeEnum::DATETIME_RANGE->value,
                        'value'       => $request->validated()[EmployeeFiltersEnum::CREATED_AT->value] ?? "",
                    ],
                ],
            ]);
    }

    public function store(EmployeeCreateRequest $request): RedirectResponse
    {
        try {
            $payload = $request->validated();
            $payload['branch_id'] = auth()->user()?->branch_id ?? $request->input('branch_id') ?? \App\Models\Branch::first()?->id;

            $this->service->create(
                payload: $payload
            );
            $flash = [
                "message" => 'Employee created successfully.'
            ];
        } catch (Exception $e) {
            $flash = [
                "isSuccess" => false,
                "message"   => "Employee creation failed!",
            ];

            Log::error("Employee creation failed!", [
                "message" => $e->getMessage(),
                "traces"  => $e->getTrace()
            ]);
        }

        return redirect()
            ->route('employees.index')
            ->with('flash', $flash);
    }

    public function update(EmployeeUpdateRequest $request, $id): RedirectResponse
    {
        try {
            $payload = $request->validated();
            if ($request->has('branch_id') || !auth()->user()?->branch_id) {
                $payload['branch_id'] = $request->input('branch_id') ?? auth()->user()?->branch_id;
            }
            $this->service->update(
                id: $id,
                payload: $payload
            );
            $flash = [
                "message" => 'Employee updated successfully.'
            ];
        } catch (EmployeeNotFoundException $e) {
            $flash = [
                "isSuccess" => false,
                "message"   => $e->getMessage(),
            ];
        } catch (Exception $e) {
            $flash = [
                "isSuccess" => false,
                "message"   => "Employee update failed!",
            ];

            Log::error("Employee update failed!", [
                "message" => $e->getMessage(),
                "traces"  => $e->getTrace()
            ]);
        }

        return redirect()
            ->route('employees.index')
            ->with('flash', $flash);
    }

    public function destroy($id): RedirectResponse
    {
        try {
            $this->service->delete(id: $id);
            $flash = [
                "message" => 'Employee deleted successfully.'
            ];
        } catch (EmployeeNotFoundException $e) {
            $flash = [
                "isSuccess" => false,
                "message"   => $e->getMessage(),
            ];
        } catch (Exception $e) {
            $flash = [
                "isSuccess" => false,
                "message"   => "Employee deletion failed!",
            ];

            Log::error("Employee deletion failed!", [
                "message" => $e->getMessage(),
                "traces"  => $e->getTrace()
            ]);
        }

        return redirect()
            ->route('employees.index')
            ->with('flash', $flash);
    }
}
