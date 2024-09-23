<?php
namespace App\Http\Controllers\Admin\Roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    private array $data = [];

    public function __construct()
    {}

    public function index(Request $request): View
    {
        $page = $request->get('page', 1);
        $this->data['roles'] = Role::orderBy('id', 'DESC')->paginate(5);
        return view('admin.roles.index', $this->data)->with('i', ($page - 1) * 5);
    }

    public function create(): View
    {
        $this->data['permissions'] = Permission::all();
        return view('admin.roles.create', $this->data);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $roleData = $request->only(['role_name', 'role_slug', 'description']);
        $roleData['is_active'] = true;
        Role::create($roleData);
        return redirect()->route('roles.index')->with('success', __('Role created successfully!'));
    }

    public function show(int $id): View
    {
        $this->data['role'] = Role::with('permissions')->findOrFail($id);
        return view('admin.roles.show', $this->data);
    }

    public function edit(int $id): View
    {
        $this->data['role'] = Role::findOrFail($id);
        return view('admin.roles.edit', $this->data);
    }

    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        $role->update($request->validated());
        return redirect()->route('roles.index')->with('success', __('Role updated successfully!'));
    }

    public function destroy(int $id): RedirectResponse
    {
        Role::destroy($id);
        return redirect()->route('roles.index')->with('success', __('Role deleted successfully!'));
    }
}
