@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="container">
            <h1>Create Role</h1>
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="role_name" class="form-label">Role Name</label>
                    <input type="text" class="form-control" id="role_name" name="role_name" required>
                </div>

                <div class="mb-3">
                    <label for="role_slug" class="form-label">Role Slug</label>
                    <select class="form-select" id="role_slug" name="role_slug" required>
                        <option value="admin">Admin</option>
                        <option value="school_admin">School Admin</option>
                        <option value="teacher">Teacher</option>
                        <option value="student">Student</option>
                        <option value="parent">Parent</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Create Role</button>
            </form>
        </div>


        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

@endsection
