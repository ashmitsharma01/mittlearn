<div>
    @php
        $i = 0;
    @endphp
    {{ Form::open(['url' => route('permissions.save'), 'id' => 'update-permission-form', 'class' => 'row g-3']) }}
    <h5 class="card-title pb-0">Assign Permission To {{ ucfirst($selectedAssignTo ?? '') }}</h5>
    <hr class="form-divider">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="assign_to" id="gridRadios1" value="role"
                wire:model="selectedAssignTo" wire:change='handleAssignToTypeChange($event.target.value)'>
            <label class="form-check-label" for="gridRadios1">
                Roles
            </label>
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="assign_to" id="gridRadios2" value="user"
                wire:model="selectedAssignTo" wire:change='handleAssignToTypeChange($event.target.value)'>
            <label class="form-check-label" for="gridRadios2">
                Users
            </label>
        </div>
    </div>

    @if ($selectedAssignTo)
        <div class="col-md-4 col-sm-3 col-xs-12">
            <label class="form-label">Role</label>
            {{ Form::select('role_id', $rolesList, null, ['class' => 'form-select', 'placeholder' => '--Select--', 'wire:change' => 'handleChangeRole($event.target.value)']) }}
        </div>
    @endif

    @if ($selectedAssignTo == 'user')
        <div class="col-md-4 col-sm-3 col-xs-12">
            <label class="form-label">User</label>
            {{ Form::select('user_id', $usersList, null, ['class' => 'form-select', 'placeholder' => '--Select--', 'wire:change' => 'handleChangeUser($event.target.value)']) }}
        </div>
    @endif

    @if ($selectedAssignTo)
        <h5 class="card-title">All Permissions</h5>
        <hr class="form-divider">

        {{-- <div class="col-sm-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Permissions</button>
        </div> --}}

        <div class="row col-sm-12">
            <div class="col-md-4 col-sm-3 col-xs-12">
                {{ Form::select('permission_group', config('constants.PERMISSION_CATEGORIES'), $filterPermissionGroup, ['class' => 'form-select', 'placeholder' => '--Select Group--', 'wire:change' => 'handleFilterPermissions($event.target.value, "permission_group")']) }}
            </div>
            <div class="col-md-4 col-sm-3 col-xs-12">
                {!! Form::text('permission_name', $filterPermissionName, [
                    'class' => 'form-control',
                    'id' => 'permission_name',
                    'placeholder' => 'Enter Search Text',
                    'oninput' => 'debouncedFilter(this.value)',
                ]) !!}
            </div>
            <div class="col-md-4 col-sm-3 col-xs-12">
                <button type="button" class="btn btn-danger clear-filter"
                    wire:click="handleFilterPermissions('', 'clear')">Clear</button>
            </div>
        </div>
        {{ Form::open(['url' => "route('save-permissions')"]) }}
        <table class="table table-striped table-bordered">
            <tbody>
                @foreach ($permissions as $permissionKey => $permissionList)
                    @php
                        $i++;
                    @endphp
                    <tr>
                        <th class="bg-default text-primary" colspan="4">{{ strtoupper($permissionKey) }} Routes</th>
                    </tr>
                    <tr>
                        <td>S.No</td>
                        <td>Permssion</td>
                        <td>Title</td>
                        <td>Description</td>
                    </tr>
                    @foreach ($permissionList as $key => $val)
                        @php
                            $isPermissionsAssigned = in_array($val['id'], $assignedPermissions);
                        @endphp
                        <tr>
                            <td class="text-center" width="10%">{{ $i }}.{{ $key + 1 }}</td>
                            <td class="text-center" width="10%">
                                {{ Form::hidden('ids[]', $val['id']) }}
                                {{ Form::checkbox('permissions[' . $val['id'] . ']', null, $isPermissionsAssigned ? true : false, ['class' => $key == 'super_admin' ? 'disable-checkbox' : '']) }}
                            </td>
                            <td>{{ $val['title'] }}</span></td>
                            <td>{{ $val['description'] }}</span></td>
                        </tr>
                    @endforeach
                    {{-- <tr>
                        <th colspan="3">&nbsp;</th>
                        <th class="text-right">
                            <div class="col-md-12 text-right p-right-0">
                                <input type="submit" value="Update" class="btn btn-primary" />
                            </div>
                        </th>
                    </tr> --}}
                @endforeach
            </tbody>
        </table>

        <div class="col-sm-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Permissions</button>
        </div>
        {{ Form::close() }}

    @endif
    {{ Form::close() }}
    <script>
        let debounceTimeout;

        function debouncedFilter(value) {
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(function() {
                @this.call('handleFilterPermissions', value, 'permission_name');
            }, 500); // 500ms debounce time
        }
    </script>
</div>
