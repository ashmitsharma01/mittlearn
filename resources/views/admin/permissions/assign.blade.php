@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="container">
            <h2>Assign Permissions</h2>

            <!-- Radio Buttons to Select Assignment Type -->
            <div class="form-group">
                <label>
                    <input type="radio" name="assign_type" value="roles" checked> Assign Permissions to Roles
                </label>
                <label>
                    <input type="radio" name="assign_type" value="users"> Assign Permissions to Users
                </label>
            </div>

            <!-- Role Permissions Section -->
            <div id="rolePermissionsSection">
                <form action="{{ route('admin.permissions.assignToRole') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="role">Select Role:</label>
                        <select name="role_id" id="role" class="form-control">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Permission</th>
                                    @foreach ($roles as $role)
                                        <th>{{ $role->role_name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissions as $permission)
                                    <tr>
                                        <td>{{ $permission->title }}</td>
                                        @foreach ($roles as $role)
                                            <td>
                                                <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}"
                                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Permissions</button>
                </form>
            </div>

            <!-- User Permissions Section (Initially Hidden) -->
            <div id="userPermissionsSection" style="display:none;">
                <form action="{{ route('admin.permissions.assignToUser') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="user">Select User:</label>
                        <select name="user_id" id="user" class="form-control">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Permission</th>
                                    @foreach ($users as $user)
                                        <th>{{ $user->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissions as $permission)
                                    <tr>
                                        <td>{{ $permission->title }}</td>
                                        @foreach ($users as $user)
                                            <td>
                                                <input type="checkbox" name="permission_ids[]"
                                                    value="{{ $permission->id }}"
                                                    {{ $user->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Permissions</button>
                </form>
            </div>
        </div>

        <script>
            document.querySelectorAll('input[name="assign_type"]').forEach(function(el) {
                el.addEventListener('change', function(e) {
                    if (e.target.value === 'roles') {
                        document.getElementById('rolePermissionsSection').style.display = 'block';
                        document.getElementById('userPermissionsSection').style.display = 'none';
                    } else {
                        document.getElementById('rolePermissionsSection').style.display = 'none';
                        document.getElementById('userPermissionsSection').style.display = 'block';
                    }
                });
            });
        </script>


    </div>
@endsection
