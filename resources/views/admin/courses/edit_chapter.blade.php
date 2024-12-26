@extends('admin.layouts.master')
@section('content')
    <div id="page-header" class="page-header">
        <section class="section">
            <div class="pagetitle">
                <div class="pagetitle">
                    <h1>Edit Course Chapter</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">Home</li>
                            <li class="breadcrumb-item active">Courses</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="card-title">Edit Chapter Content</div>
                                </div>
                                <div class="col-sm-6 text-end mt-3">
                                    <button type="button" class="btn btn-success" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" data-bs-title="Create Folder">
                                        <span data-bs-target="#createFolder" data-bs-toggle="modal">Create New Folder</span>
                                    </button>
                                </div>
                            </div>
                            <hr class="form-divider">

                            {{ Form::model($chapter ?? null, [
                                'url' => route('course.chapter.update', $chapter->id),
                                'method' => 'PUT',
                                'id' => 'edit-chapter-form',
                                'class' => 'row g-3',
                                'files' => true,
                            ]) }}

                            <div class="row">
                               
                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    {!! Form::label('chapter_title', 'Chapter Title', ['class' => 'form-label']) !!}
                                    {{ Form::text('chapter_title', $chapter->chapter_name, [
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                        'placeholder' => 'Chapter Title',
                                    ]) }}
                                </div>

                               
                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    {!! Form::label('chapter_description', 'Chapter Description', ['class' => 'form-label']) !!}
                                    {{ Form::text('chapter_description', $chapter->chapter_description, [
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                        'placeholder' => 'Chapter Description',
                                    ]) }}
                                </div>

                               
                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    {!! Form::label('sort_order', 'Sort Order', ['class' => 'form-label']) !!}
                                    {{ Form::number('sort_order', $chapter->sort_order, [
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                        'placeholder' => 'Sort Order',
                                    ]) }}
                                </div>

                               
                                <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                                    {!! Form::label('supporting_folder_id', 'Select Supporting Folder', ['class' => 'form-label']) !!}
                                    {!! Form::select('supporting_folder_id', $folder_list, $chapter->supporting_folder_id, [
                                        'class' => 'form-control form-select fs-8',
                                        'autocomplete' => 'off',
                                        'placeholder' => 'Select',
                                    ]) !!}
                                </div>
                                <div class="col-md-10 input-div">
                                    {!! Form::label('chapter_file', 'Chapter File/Content', ['class' => 'form-label']) !!}
                                    {!! Form::file('chapter_file[0]', ['class' => 'form-control']) !!}
                                </div>
                                <div class="col-md-2 input-div mt-4">
                                    <button type="button" id="add-more" class="btn btn-success mt-2">Add More
                                        Files</button>
                                </div>
                                <div class="col-md-12 add-more-cols mt-3">
                                </div>                               
                                <div class="col-md-12 col-sm-12 col-xs-12 input-div mt-2">
                                    <label class="form-label">Uploaded Files</h6>
                                        <hr class="form-divider">
                                        <div class="row">
                                            @foreach ($chapter_content as $file)
                                                <div class="col-md-3 col-sm-3 col-4 mb-3 position-relative class-item">
                                                    <div class="card">
                                                        <a href="{{ Storage::url('uploads/course_chapter_files/' . $file->attachment_file) }}"
                                                            target="_blank">
                                                            @if (in_array($file->file_extension, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                                                <img src="{{ Storage::url('uploads/course_chapter_files/' . $file->attachment_file) }}"
                                                                    class="card-img-top" alt="{{ $file->original_name }}"
                                                                    style="height: 100px; object-fit: contain;">
                                                            @else
                                                                <div class="card-body text-center">
                                                                    <i
                                                                        class="fa fa-file-{{ $file->file_extension }} fa-3x"></i>
                                                                </div>
                                                            @endif
                                                        </a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                                            onclick="confirmDelete('{{ route('course.chapter.file.delete', $file->id) }}')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <hr class="form-divider">
                                        </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="reset" class="btn btn-secondary"
                                        onclick="window.location.reload();">Reset</button>
                                </div>
                            </div>

                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>
    <script>
        document.getElementById('add-more').addEventListener('click', function() {
            const container = document.querySelector('.add-more-cols');
            const count = container.childElementCount + 1;
            const newInput = `
                <div class="row">
                    <div class="col-md-10 col-sm-10 col-xs-12 input-div">
                        <input type="file" name="chapter_file[${count}]" class="form-control" />
                    </div>
                    <div class="col-md-2 d-flex align-items-end input-div">
                        <button type="button" class="btn btn-danger btn-sm remove-file">Remove</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newInput);
        });

        // Remove dynamically added file inputs
        document.querySelector('.add-more-cols').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-file')) {
                e.target.closest('.row').remove();
            }
        });
    </script>
@endsection
