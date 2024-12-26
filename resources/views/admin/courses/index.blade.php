@extends('admin.layouts.master')

@section('content')
    <div>
        <div class="pagetitle">
            <h1>Courses</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active">Courses</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title">All Courses</h5>
                                <div class="text-end">
                                    @isPermission('course.create')
                                        <a class="btn btn-success addnew" href="{{ route('course.create') }}">Add New</a>
                                    @endisPermission
                                </div>
                            </div>
                            <div class="table-responsive tbleDiv ">
                                <table id="datatable" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Course Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($courses as $course)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="d-flex justify-content-between align-items-center">
                                                    <span>{{ $course->course_name }}</span>
                                                    <a class="btn btn-success btn-sm text-end ms-auto"
                                                        href="{{ route('course.add.chapter', $course->id) }}" title="Edit">
                                                        Add Chapters
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @isPermission('course.edit')
                                                            <a class="btn btn-warning btn-sm me-2"
                                                                href="{{ route('course.edit', $course->id) }}" title="Edit">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        @endisPermission
                                                        @isPermission('course.delete')
                                                            <a class="btn btn-danger btn-sm me-2" href="javascript:void(0);"
                                                                onclick="confirmDelete('{{ route('course.delete', $course->id) }}')"
                                                                title="Delete">
                                                                <i class="fa fa-trash"></i>
                                                            </a>
                                                        @endisPermission

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-right text-right">
                                {!! $courses->links('pagination::bootstrap-4') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
