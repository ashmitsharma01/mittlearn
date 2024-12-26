@extends('admin.layouts.master')

@section('content')
    <div class="pagetitle">
        <h1>Subjects</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Home</li>
                <li class="breadcrumb-item active">Planners</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="card-title">All Planners</div>
                            </div>
                            <div class="col-sm-6 text-end mt-3">
                                {{-- @isPermission('planner.create') --}}
                                    <a href="{{ route('planner.create') }}" class="btn btn-success">
                                        Add New
                                    </a>
                                {{-- @endisPermission --}}
                            </div>
                        </div>
                        <div class="table-responsive tbleDiv ">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th><b>Chapter Title</b></th>
                                        <th><b>Board</b></th>
                                        <th><b>Medium</b></th>
                                        <th>Series</th>
                                        <th>Class</th>
                                        <th>Allotted Days</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $data->currentPage() * $data->perPage() - $data->perPage() + $loop->iteration . '.' }}
                                            </td>
                                            <td>{{ $item->chapter_title}}</td>
                                            <td>{{ $item->board->name}}</td>
                                            <td>{{ $item->medium->name}}</td>
                                            <td>{{ $item->series->name}}</td>
                                            <td>{{ $item->class->name}}</td>
                                            <td>{{ $item->allotted_days}}</td>
                                            
                                            <td>
                                                {{-- @isPermission('planner.edit') --}}
                                                    <a class="btn btn-sm btn-warning"
                                                        href="{{ route('planner.edit', $item->id) }}"><i
                                                            class="fa fa-pencil"></i></a>
                                                {{-- @endisPermission --}}

                                                {{-- @isPermission('planner.delete') --}}
                                                    <a class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete('{{ route('planner.delete', $item->id) }}')">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                {{-- @endisPermission --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-right text-right">
                            {!! $data->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
