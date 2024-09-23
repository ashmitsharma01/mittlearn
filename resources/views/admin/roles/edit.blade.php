@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="container">
            <h1>Edit Role</h1>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="role_name" class="form-label">Role Name</label>
                    <input type="text" class="form-control" id="role_name" name="role_name"
                        value="{{ $role->role_name }}" required>
                </div>

                <div class="mb-3">
                    <label for="role_slug" class="form-label">Role Slug</label>
                    <select class="form-select" id="role_slug" name="role_slug" required>
                        <option value="admin" {{ $role->role_slug == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="school_admin" {{ $role->role_slug == 'school_admin' ? 'selected' : '' }}>School Admin
                        </option>
                        <option value="teacher" {{ $role->role_slug == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="student" {{ $role->role_slug == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="parent" {{ $role->role_slug == 'parent' ? 'selected' : '' }}>Parent</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description">{{ $role->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Role</button>
            </form>
        </div>

    </div>

@endsection
