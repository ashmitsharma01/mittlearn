<?php

namespace App\Http\Controllers\admin\roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    private array $data = [];

    public function __construct()
    {}

    public function index(Request $request): View
    {
        $page = $request->get('page', 1);
        $this->data['permissions'] = Permission::orderBy('id', 'DESC')->paginate(5);
        return view('admin.permissions.index', $this->data)->with('i', ($page - 1) * 5);
    }

    public function create(): View
    {
        $this->data['permissions'] = Permission::get();
        return view('admin.permissions.create', $this->data);
    }
    public function store(PermissionRequest $request): RedirectResponse
    {
        Permission::create($request->validated());

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }
    public function show($id): View
    {
        $this->data['permission'] = Permission::findOrFail($id);
        return view('admin.permissions.show', $this->data);
    }

    public function edit($id): View
    {
        $this->data['permission'] = Permission::findOrFail($id);
        return view('admin.permissions.edit', $this->data);
    }

    public function update(PermissionRequest $request, $id): RedirectResponse
    {
        $permission = Permission::findOrFail($id);
        $permission->update($request->validated());

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        Permission::findOrFail($id)->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }

    public function showAssignPermissionsForm(): View
    {
        $this->data['roles'] = Role::with('permissions')->get();
        $this->data['permissions'] = Permission::all();
        $this->data['users'] = User::all();

        return view('admin.permissions.assign', $this->data);
    }

    public function assignToRole(Request $request): RedirectResponse
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        $role = Role::findOrFail($request->role_id);
        $role->permissions()->sync($request->permission_ids);

        return redirect()->back()->with('success', 'Permissions assigned to role successfully.');
    }
    public function assignToUser(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->permissions()->sync($request->permission_ids); // Syncing permissions

        return redirect()->back()->with('success', 'Permissions assigned to user successfully.');
    }

}
