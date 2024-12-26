<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserRole;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Log;

class AssignPermissionForm extends Component
{
    public $permissions = null;
    public $rolesList = [];
    public $usersList = [];
    public $assignedPermissions = [];
    public $filterPermissionGroup = null;
    public $filterPermissionName = '';

    public $isClearPermissionFilters = 'yes';
    public $selectedAssignTo = 'role';
    public $selectedRole = '';
    public $selectedRoleId = '';
    public $selectedUserId = '';

    public function mount($permissions) {
        $this->permissions = $permissions;
        $this->rolesList = getRoles();
        $this->getPermissionList();
    }

    public function handleAssignToTypeChange($value) {
        $this->selectedAssignTo = $value;
        Log::info('handleAssignToTypeChange::', [$value]);
    }

    public function handleChangeRole($value)
    {
        $roleData = Role::find($value);
        $this->selectedRoleId = $roleData->id;
        $this->selectedRole = $roleData->role_slug;
        $this->getUsersByRole();
        $this->getAssignedPermissions();
    }
    public function handleChangeUser($value)
    {
        $this->selectedUserId = $value;
        $this->getAssignedPermissions();
    }

    public function handleFilterPermissions($value, $fieldName){
        if ($fieldName == 'clear') {
            $this->isClearPermissionFilters = 'yes';
            $this->filterPermissionGroup = null;
            $this->filterPermissionName = '';
        } else {
            $this->isClearPermissionFilters = 'no';
            if ($fieldName == 'permission_group')
                $this->filterPermissionGroup = $value ?? null;
            if ($fieldName == 'permission_name')
                $this->filterPermissionName = $value ?? null;
        }
        $this->getPermissionList();
    }
    public function render()
    {
        return view('livewire.assign-permission-form');
    }

    function getUsersByRole() {
        $users = UserRole::with('user')->whereRoleSlug($this->selectedRole)->get()->pluck('user.name', 'user.id');
        $this->usersList = $users ?? [];
    }
    function getAssignedPermissions() {
        $this->assignedPermissions = getAssignedPermissionsByRoleUser($this->selectedRoleId, $this->selectedUserId);
    }
    function getPermissionList() {
        $permissionQuery = Permission::select('id', 'parent_id', 'slug', 'title', 'description', 'category');
        if ($this->filterPermissionGroup) {
            $permissionQuery->where('category', $this->filterPermissionGroup);
        }
        if ($this->filterPermissionName) {
            $permissionQuery->where('title', 'LIKE', '%'.$this->filterPermissionName.'%');
        }
        $pData = $permissionQuery->get()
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

        $this->permissions = $pData;
    }
}
