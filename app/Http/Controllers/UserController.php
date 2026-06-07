<?php

namespace App\Http\Controllers;

use App\Enums\Core\FilterFieldTypeEnum;
use App\Enums\Core\SortOrderEnum;
use App\Enums\User\UserFiltersEnum;
use App\Enums\User\UserSortFieldsEnum;
use App\Helpers\BaseHelper;
use App\Http\Requests\User\UserIndexRequest;
use App\Models\Branch;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function index(UserIndexRequest $request)
    {
        if ($request->inertia == "disabled") {
            $query = $request->validated();
            $query["sort_by"] = UserSortFieldsEnum::NAME->value;
            return $this->service->getAll($query);
        }

        $params = $request->validated();
        $params['expand'] = array_unique(array_merge($params['expand'] ?? [], ['branch']));

        return Inertia::render(
            component: 'User/Index',
            props: [
                'users' => $this->service->getAll($params),
                'branches' => Branch::all(),
                'filters'   => [
                    UserFiltersEnum::NAME->value  => [
                        'label'       => UserFiltersEnum::NAME->label(),
                        'placeholder' => 'Enter name.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[UserFiltersEnum::NAME->value] ?? "",
                    ],
                    UserFiltersEnum::EMAIL->value => [
                        'label'       => UserFiltersEnum::EMAIL->label(),
                        'placeholder' => 'Enter email.',
                        'type'        => FilterFieldTypeEnum::STRING->value,
                        'value'       => $request->validated()[UserFiltersEnum::EMAIL->value] ?? "",
                    ],
                    "sort_by"                     => [
                        'label'       => 'Sort By',
                        'placeholder' => 'Select a sort field',
                        'type'        => FilterFieldTypeEnum::SELECT_STATIC->value,
                        'value'       => $request->validated()['sort_by'] ?? "",
                        'options'     => BaseHelper::convertKeyValueToLabelValueArray(UserSortFieldsEnum::choices()),
                    ],
                    "sort_order"                  => [
                        'label'       => 'Sort order',
                        'placeholder' => 'Select a sort order',
                        'type'        => FilterFieldTypeEnum::SELECT_STATIC->value,
                        'value'       => $request->validated()['sort_order'] ?? "",
                        'options'     => BaseHelper::convertKeyValueToLabelValueArray(SortOrderEnum::choices()),
                    ]
                ],
            ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|string|in:pusat,cabang,kasir',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'branch_id' => $validated['branch_id'],
        ]);

        return redirect()->route('users.index')->with('flash', [
            'message' => 'User berhasil ditambahkan.'
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|in:pusat,cabang,kasir',
            'branch_id' => 'nullable|exists:branches,id',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'branch_id' => $validated['branch_id'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('flash', [
            'message' => 'User berhasil diperbarui.'
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('flash', [
                'isSuccess' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.'
            ]);
        }

        $user->delete();

        return redirect()->route('users.index')->with('flash', [
            'message' => 'User berhasil dihapus.'
        ]);
    }
}
