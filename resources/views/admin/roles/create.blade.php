@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="pagetitle">
            <h1>Create Role</h1>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Create Role</h5>

                            <!-- General Form Elements -->
                            <form action="{{ route('roles.store') }}" method="POST">
                                @csrf
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-2 col-form-label">Role Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="role_name" name="role_name" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Select</label>
                                    <div class="col-sm-10">
                                        <select class="form-select" id="role_slug" name="role_slug" required>
                                            <option value="admin">Admin</option>
                                            <option value="school_admin">School Admin</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="student">Student</option>
                                            <option value="parent">Parent</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="description" class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="description" name="description"></textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Create Role</button>
                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </section>
    </div>
@endsection
