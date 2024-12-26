@extends('admin.layouts.master')

@section('content')

    <div>
        <div class="pagetitle">
            <h1> Users</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" action="{{ route('user.index') }}">
                                <div class="d-flex align-items-center mt-4">
                                    <div class="col-md-4 me-2">
                                        <input type="text" class="form-control" placeholder="Search by Name"
                                            name="name" value="{{ request('name') }}">
                                    </div>
                                    <div class="col-md-3 me-2">
                                        <input type="text" class="form-control" placeholder="Search by Mobile No."
                                            name="mobile_no" value="{{ request('mobile_no') }}">
                                    </div>
                                    <div class="col-md-4 me-2">
                                        <input type="text" class="form-control" placeholder="Search by Email"
                                            name="email" value="{{ request('email') }}">
                                    </div>
                                    <div class="col-md-2 me-2">
                                        <input type="hidden" class="form-control" placeholder="Search by Email"
                                            name="role" value="{{ request('role') }}">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-sm-between">
                                <h5 class="card-title">All Users</h5>
                                @isPermission('user.create')
                                    <a class="btn btn-success " href="{{ route('user.create') }}">Add New</a>
                                @endisPermission
                            </div>
                            <hr class="form-divider">
                            <div class="table-responsive tbleDiv ">
                                <table class="table table-striped table-bordered mt-4">
                                    <thead>

                                        <tr>
                                            <th>S.No</th>
                                            <th>Name</th>
                                            <th>
                                                <b>Email/Mobile No.</b>
                                            </th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($datas))
                                            @foreach ($datas as $data)
                                                <tr>
                                                    <td>{{ $datas->currentPage() * $datas->perPage() - $datas->perPage() + $loop->iteration . '.' }}
                                                    </td>
                                                    <td>{{ $data->name }}</td>
                                                    <td>{{ $data->email ?? 'N/A' }}</td>
                                                    <td>{{ $data->role->role_name ?? 'N/A' }}</td>
                                                    <td>
                                                        @isPermission('user.view')
                                                            <a class="btn btn-sm btn-info me-1"
                                                                href="{{ route('user.view', $data->id) }}"><i
                                                                    class="fa fa-eye"></i></a>
                                                        @endisPermission
                                                        @isPermission('user.edit')
                                                            <a class="btn btn-sm btn-warning"
                                                                href="{{ route('user.edit', $data->id) }}"><i
                                                                    class="fa fa-pencil"></i></a>
                                                        @endisPermission
                                                        {{-- @isPermission('user.delete')
                                                            <a class="btn btn-sm btn-danger"
                                                                onclick="confirmDelete('{{ route('user.delete', $data->id) }}')"><i
                                                                    class="fa fa-trash"></i></a>
                                                        @endisPermission --}}
                                                        @isPermission('user.delete')
                                                        <a class="btn btn-sm statusBtn {{ $data->status == 1 ? 'btn-success' : 'btn-danger' }}"
                                                            onclick="confirmStatus('{{ route('user.active.inactive', $data->id) }}')">
                                                            {{ $data->status == 1 ? 'Active' : 'Inactive' }}
                                                        </a>
                                                        @endisPermission
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">There is no data</td>
                                            </tr>
                                        @endif

                                    </tbody>

                                </table>
                            </div>
                            <div class="d-flex justify-content-right text-right">
                                {!! $datas->appends(request()->query())->links('pagination::bootstrap-4') !!}
                            </div>

                        </div>
                    </div>

                </div>
        </section>
    </div>


@endsection
