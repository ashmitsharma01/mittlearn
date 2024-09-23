@extends('admin.layouts.master')

@section('content')
    <div id="page-header" class="page-header">

        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="">
                    <h2>Role Management</h2>

                </div>
                <div class="text-end">
                    {{-- @can('role-create') --}}
                    <a class="btn btn-success" href="{{ route('roles.create') }}"> Create New Role</a>
                    {{-- @endcan --}}
                </div>
            </div>
        </div>



        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Slug</th>
                <th width="280px">Action</th>
            </tr>
            @foreach ($roles as $key => $role)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $role->role_name }}</td>
                    <td>{{ $role->role_slug }}</td>
                    <td>
                        <a class="btn btn-info" href="{{ route('roles.show', $role->id) }}">Show</a>
                        {{-- @can('role-edit') --}}
                        <a class="btn btn-primary" href="{{ route('roles.edit', $role->id) }}">Edit</a>
                        {{-- @endcan --}}
                        {{-- @can('role-delete') --}}
                        {!! Form::open(['method' => 'DELETE', 'route' => ['roles.destroy', $role->id], 'style' => 'display:inline']) !!}
                        {!! Form::submit('Delete', ['class' => 'btn btn-danger']) !!}
                        {!! Form::close() !!}
                        {{-- @endcan --}}
                    </td>
                </tr>
            @endforeach
        </table>


        {!! $roles->render() !!}
    </div>
@endsection
