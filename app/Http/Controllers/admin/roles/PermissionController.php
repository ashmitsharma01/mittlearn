<?php

namespace App\Http\Controllers\admin\roles;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Permission, App\Models\RolePermission, App\Models\UserPermission;
use App\Models\Role;
use App\Models\User;


class PermissionController extends Controller
{
    private array $data = [];

    public function __construct() {}

    public function index(Request $request): View
    {
        $page = $request->get('page', 1);
        $this->data['permissions'] = Permission::orderBy('id', 'DESC')->get();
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

    public function assignPermissions(): View
    {
        $permissions = Permission::select('id', 'parent_id', 'slug', 'title', 'description', 'category')
            ->get()
            ->groupBy('category')
            ->map(function ($items) {
                return $items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'parent_id' => $item->parent_id,
                        'slug'      => $item->slug,
                        'title'     => $item->title,
                        'description' => $item->description,
                    ];
                })->toArray();
            })
            ->toArray();
        $this->data['permissions'] = $permissions;

        return view('admin.permissions.assign', $this->data);
    }
    public function saveAssigndPermissions(Request $request)
    {
        $rolePermissionArr = $userPermissionArr = [];
        if ($request->assign_to == 'role' && $request->role_id) {
            RolePermission::whereRoleId($request->role_id)->delete();
        }
        if ($request->assign_to == 'user' && $request->user_id) {
            UserPermission::whereUserId($request->user_id)->delete();
        }

        foreach ($request->permissions as $k => $val) {
            if ($val == 'on') {
                if ($request->assign_to == 'role' && $request->role_id) {
                    $rolePermissionArr[] =  ['role_id' => $request->role_id, 'permission_id' => $k];
                }
                if ($request->assign_to == 'user' && $request->user_id) {
                    $userPermissionArr[] =  ['user_id' => $request->user_id, 'permission_id' => $k];
                }
            }
        }
        
        if (count($rolePermissionArr)) {
            RolePermission::insert($rolePermissionArr);
        }
        if (count($userPermissionArr)) {
            UserPermission::insert($userPermissionArr);
        }
        return redirect()->back()->with('success', config('constants.FLASH_REC_UPDATE_1'));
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





    //by ashmit
    public function addPermission(Request $request)
    {
        $permissionCategory = Permission::pluck('category', 'category')->toArray();
        dd($permissionCategory);
        return view('admin.permissions.addPermission', ['data' => $permissionCategory]);
    }

    public function allPermissions(Request $request)
    {
        $data = Permission::paginate(10);
        return view('admin.permissions.allPermission', ['data' => $data]);
    }
    public function newPermissionSave(Request $request)
    {
        // dd($request->all());
        $validatedData = $request->validate([
            'category' => 'required',
            'slug' => "required|unique:permissions,slug,{$request->id}",
            'permission_type' => 'required',
            'accessable_for' => 'required',
            'title' => 'required',
        ]);
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }
        $res = Permission::updateOrCreate(
            ['id' => $request->id],
            [
                'category' => $request->category,
                'slug' => $request->slug,
                'permission_type' => $request->permission_type,
                'accessable_for' => $request->accessable_for,
                'title' => $request->title,
                'description' => $request->description,
            ]
        );
        if ($res) {
            return redirect()->route('permissions.add')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }

    public function permissionDelete($id)
    {
        $data = Permission::where('id', $id)->first();
        $data->delete();
        return redirect()->route('permissions.all')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }

    public function editPermission($id)
    {
        $data = Permission::where('id', $id)->first();
        return view('admin.permissions.addPermission', ['data' => $data]);
    }
}
