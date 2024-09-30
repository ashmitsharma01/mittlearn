@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">
        <div class="pagetitle">
            <h1>Roles Managment</h1>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Roles</h5>

                                {{-- @can('role-create') --}}
                                <a class="btn btn-success" href="{{ route('roles.create') }}">Create New Role</a>
                                {{-- @endcan --}}
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th width="280px">Action</th>
                                        {{-- <th data-type="date" data-format="YYYY/DD/MM">Start Date</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $key => $role)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $role->role_name }}</td>
                                            <td>{{ $role->role_slug }}</td>
                                            <td>
                                                <a class="btn btn-info" href="{{ route('roles.show', $role->id) }}">Show</a>
                                                {{-- @can('role-edit') --}}
                                                <a class="btn btn-primary"
                                                    href="{{ route('roles.edit', $role->id) }}">Edit</a>
                                                {{-- @endcan --}}
                                                {{-- @can('role-delete') --}}
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['roles.destroy', $role->id], 'style' => 'display:inline']) !!}
                                                {!! Form::submit('Delete', ['class' => 'btn btn-danger']) !!}
                                                {!! Form::close() !!}
                                                {{-- @endcan --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->
                        </div>
                    </div>
                </div>
                {!! $roles->render() !!}
            </div>
        </section>
    </div>
@endsection
