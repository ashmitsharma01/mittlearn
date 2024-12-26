@extends('schoolPortal.layouts.master')
@section('content')
    <div class="dashboardMain">
        @include('admin.layouts.flash-messages')

        <div class="cardBox">
            <div class="headingBx d-block d-md-flex">
                <h4 class="fs-5 mb-2 mb-md-0">Uploaded Content</h4>
                <div class="d-flex align-items-center gap-2">
                    <div class="searchContent">
                        <div class="searchContent">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search folder">
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary-gradient-folder rounded-1 " data-bs-toggle="tooltip"
                        data-bs-placement="bottom" data-bs-title="Create Folder"><span data-bs-target="#createFolder"
                            data-bs-toggle="modal">Create New Folder</span></button>
                </div>
            </div>
            <h6 class="m-0 pb-3 fw-semibold">School Digital Content</h6>
            <div class="row m-0">

                <div id="search-results" class="row mt-3">
                    @if ($folderListing && $folderListing->isNotEmpty())
                        @foreach ($folderListing as $data)
                            <div class="col-md-4 col-xl-3 px-2 mb-3 position-relative class-item"
                                data-title="{{ $data->folder_name }}">
                                <a href="{{ route('content.folder.view', $data->id) }}" class="digitaluplBox h-100"
                                    style="background-color: {{ $data->folder_color }};">
                                    <figure class="m-0">
                                        <img src="{{ asset($data->folder_icon) }}" alt="">
                                    </figure>
                                    <span class="folder-name">{{ $data->folder_name }} <b>{{ $data->file_count_count }}
                                            Files</b></span>
                                </a>
                                <!-- Delete Button -->
                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0  me-2"
                                    onclick="confirmDelete('{{ route('content.delete', $data->id) }}')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <p>
                            School Digital Content has no data.
                            <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#createFolder">
                                Click here to create
                            </a>.
                        </p>
                    @endif
                </div>
            </div>
        </div>
        <div class="modal fade" id="createFolder">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header align-items-start border-0">
                        <div class="">
                            <h1 class="modal-title fs-5" id="exampleModalToggleLabel">Create New Folder</h1>
                            <p class="m-0">Lorem Ipsum simply dummy text</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('sp.create.folder') }}" method="POST">
                            @csrf <!-- Include CSRF token for security -->
                            <div class="formPanel">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group mb-3">
                                            <label for="folder_name">Enter Folder Name</label>
                                            <input type="text" class="form-control" id="folder_name" name="folder_name"
                                                placeholder="Enter here" required>

                                            <label class="mt-2" for="folder_color">Select Folder Color</label>
                                            <input type="color" class="form-control" id="folder_color" value="#DBF8EA"
                                                name="folder_color" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-end flex-column">
                                <button type="submit" class="btn btn-primary-gradient rounded-1 mb-2">Submit</button>
                                <button type="button" class="btn backbtn fw-regular">Back</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var globalVar = {
                page: 'content_upload',
            };
        </script>

    @endsection
