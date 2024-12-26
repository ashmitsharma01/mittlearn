@extends('admin.layouts.master')

@section('content')
    <div class="pagetitle">
        <h1>Schools List</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Home</li>
                <li class="breadcrumb-item active">Schools List</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">All Schools</div>
                        <div class="table-responsive tbleDiv ">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th><b>Name</b></th>
                                        <th><b>Approved By</b></th>
                                        <th><b>Status</b></th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($SchoolList))
                                        @foreach ($SchoolList as $item)
                                            <tr>
                                                <td>{{ $SchoolList->currentPage() * $SchoolList->perPage() - $SchoolList->perPage() + $loop->iteration . '.' }}
                                                </td>
                                                <td>{{ $item->name ?? '' }}</td>
                                                <td>
                                                    {{ $item->userSchool->name ?? 'N/A' }}
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge {{ $item->is_verified_by_admin ? 'text-success' : 'text-danger' }}">
                                                        {{ $item->is_verified_by_admin == 1 ? 'Verified' : 'Un Verfied' }}
                                                </td>
                                                <td>
                                                    @if ($item->is_verified_by_admin === 0)
                                                        <a class="btn btn-sm btn-info"
                                                            href="{{ route('school.verify', $item->id) }}" title="Verify">
                                                            <i class="fa fa-check-circle"></i>
                                                        </a>
                                                    @else
                                                        @isPermission('school.edit')
                                                            <a class="btn btn-sm btn-warning"
                                                                href="{{ route('school.edit', $item->id) }}" title="Edit"><i
                                                                    class="fa fa-pencil"></i></a>
                                                        @endisPermission
                                                        @isPermission('class.delete')
                                                            <a class="btn btn-danger btn-sm me-2" href="javascript:void(0);"
                                                                onclick="confirmDelete('{{ route('class.delete', $item->id) }}')"
                                                                title="Delete">
                                                                <i class="fa fa-trash"></i></a>
                                                        @endisPermission
                                                        {{-- @isPermission('access.code.edit') --}}
                                                        <a class="btn btn-primary btn-sm me-2"
                                                            href="{{ route('school.access.code', $item->id) }}">
                                                            View Access Codes
                                                        </a>
                                                        {{-- @endisPermission --}}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-right text-right">
                            {!! $SchoolList->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
