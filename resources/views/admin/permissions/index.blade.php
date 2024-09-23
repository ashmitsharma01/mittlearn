@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="container">
            <h1>Permissions</h1>

            <a href="{{ route('permissions.create') }}" class="btn btn-success mb-3">Create Permission</a>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Slug</th>
                        <th>Category</th>
                        <th>Permission Type</th>
                        <th>Accessible For</th>
                        <th>Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissions as $permission)
                        <tr>
                            <td>{{ $permission->slug }}</td>
                            <td>{{ $permission->category }}</td>
                            <td>{{ $permission->permission_type }}</td>
                            <td>{{ $permission->accessable_for }}</td>
                            <td>{{ $permission->title }}</td>
                            <td>
                                <a href="{{ route('permissions.edit', $permission->id) }}"
                                    class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
