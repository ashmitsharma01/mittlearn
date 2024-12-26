@extends('admin.layouts.master')
@section('content')
    @php
        $isEditMode = isset($course) && !empty($course);
        $heading = $isEditMode ? 'Update' : 'Add';
    @endphp
    <div id="page-header" class="page-header">
        <section class="section">
            <div class="pagetitle">
                <div class="pagetitle">
                    <h1>Course Chapters</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">Home</li>
                            <li class="breadcrumb-item active">Courses</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <section class="section">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">All Chapters</h5>
                                    <div class="text-end">
                                    </div>
                                </div>
                                <div class="table-responsive tbleDiv ">
                                    <table id="datatable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Chapter Name</th>
                                                <th>Short Order</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($chapters as $chapter)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <span>{{ $chapter->chapter_name }}</span>
                                                    </td>
                                                    <td>{{ $chapter->sort_order }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @isPermission('course.edit')
                                                                <a class="btn btn-warning btn-sm me-2"
                                                                    href="{{ route('course.chapter.edit', $chapter->id) }}"
                                                                    title="Edit">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            @endisPermission
                                                            @isPermission('course.delete')
                                                                <a class="btn btn-danger btn-sm me-2" href="javascript:void(0);"
                                                                    onclick="confirmDelete('{{ route('course.chapter.delete', $chapter->id) }}')"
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
                                    {!! $chapters->links('pagination::bootstrap-4') !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="card-title">{{ $heading }} Chapter Content</div>
                                </div>
                                <div class="col-sm-6 text-end mt-3">
                                    {{-- @isPermission('board.create') --}}
                                    <button type="button" class="btn btn-success" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" data-bs-title="Create Folder"><span
                                            data-bs-target="#createFolder" data-bs-toggle="modal">Create New
                                            Folder</span></button>
                                    {{-- @endisPermission --}}
                                </div>
                            </div>
                            <hr class="form-divider">

                            {{ Form::model($course ?? null, ['url' => route('course.add.chapter.store'), 'id' => $isEditMode ? 'edit-course-form' : 'add-course-form', 'class' => 'row g-3', 'files' => true]) }}
                            {{ Form::hidden('id', $isEditMode ? $course->id : null) }}
                            {{ Form::hidden('course_id', request()->route('course_id')) }}

                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    <div class="">
                                        {!! Form::label('chapter_title', 'Chapter Title', ['class' => 'form-label']) !!}
                                        {{ Form::text('chapter_title', null, [
                                            'class' => 'form-control',
                                            'autocomplete' => 'off',
                                            'placeholder' => 'Chapter Title',
                                        ]) }}
                                    </div>
                                </div>

                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    <div class="">
                                        {!! Form::label('chapter_description', 'Chapter Description', ['class' => 'form-label']) !!}
                                        {{ Form::text('chapter_description', null, [
                                            'class' => 'form-control',
                                            'autocomplete' => 'off',
                                            'placeholder' => 'Chapter Description',
                                        ]) }}
                                    </div>
                                </div>

                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    <div class="">
                                        {!! Form::label('sort_order', 'Sort Order', ['class' => 'form-label']) !!}
                                        {{ Form::number('sort_order', null, [
                                            'class' => 'form-control',
                                            'autocomplete' => 'off',
                                            'placeholder' => 'Sort Order',
                                        ]) }}
                                    </div>
                                </div>

                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    {!! Form::label('supporting_folder_id', 'Select Supporting Folder', ['class' => 'form-label']) !!}
                                    {!! Form::select('supporting_folder_id', $folder_list, null, [
                                        'class' => 'form-control form-select fs-8',
                                        'autocomplete' => 'off',
                                        'placeholder' => 'Select',
                                    ]) !!}
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 input-div">
                                    {!! Form::label('chapter_file', 'Chapter File/Content', ['class' => 'form-label']) !!}
                                    {!! Form::file('chapter_file[0]', ['class' => 'form-control']) !!}
                                </div>

                                <div class="col-md-2 col-sm-2 col-xs-12 input-div mt-4">
                                    <button type="button" id="add-more" class="btn btn-success"
                                        style="margin-top: 7px;">Add More Files</button>
                                </div>
                                <span class="add-more-cols">
                                </span>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" class="btn btn-secondary"
                                        onclick="window.location.reload();">Reset</button>
                                </div>

                                {!! Form::close() !!}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade" id="createFolder">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="">
                        <h5 class="modal-title" id="exampleModalToggleLabel">Create New Folder</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('create.folder') }}" method="POST">
                        @csrf <!-- Include CSRF token for security -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <label class="form-label" for="folder_name">Enter Folder Name</label>
                                    <input type="text" class="form-control" id="folder_name" name="folder_name"
                                        placeholder="Enter here" required>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12 mt-3">
                                    <label class="form-label" for="folder_color">Select Folder Color</label>
                                    <input type="color" class="form-control" id="folder_color" value="#DBF8EA"
                                        name="folder_color" required>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-end flex-column mt-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let fileIndex = 0; // To keep track of the index for the file inputs

            // Add More functionality
            document.getElementById('add-more').addEventListener('click', function() {
                fileIndex++;

                // Create a new file input group with a unique index
                const fileGroup = `
                <div class="row">
                    <div class="col-md-10 col-sm-10 col-xs-12 input-div" id="file-group-${fileIndex}">
                        <input type="file" name="chapter_file[${fileIndex}]" class="form-control" />
                    </div>
                    <div class="col-md-2 d-flex align-items-end input-div">
                        <button type="button" class="btn btn-danger btn-sm remove-file" data-index="${fileIndex}">Remove</button>
                    </div>
                </div>
                `;
                // Append the new file input group to the `.add-more-cols` div
                const container = document.querySelector('.add-more-cols');
                container.insertAdjacentHTML('beforeend', fileGroup);
            });
            // Remove dynamically added file inputs
            document.querySelector('.add-more-cols').addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-file')) {
                    e.target.closest('.row').remove();
                }
            });
        });
    </script>
@endsection
