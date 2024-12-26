@extends('admin.layouts.master')

@section('content')
    <div class="pagetitle">
        <h1>Folders</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Home</li>
                <li class="breadcrumb-item active">Folders</li>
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
                                <div class="card-title">All Folders</div>
                            </div>
                            <div class="col-sm-6 text-end mt-3">
                                {{-- @isPermission('create.folder') --}}
                                <a href="javascript:void(0)" class="btn btn-success"data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Create Folder"><span
                                        data-bs-target="#createFolder" data-bs-toggle="modal">Create New Folder</span>
                                </a>
                                {{-- @endisPermission --}}
                            </div>
                        </div>
                        <hr class="form-divider">
                        <div class="table-responsive tbleDiv ">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th><b>Folder Name</b></th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($folderListing as $item)
                                        <tr>
                                            <td>{{ $folderListing->currentPage() * $folderListing->perPage() - $folderListing->perPage() + $loop->iteration . '.' }}
                                            </td>
                                            <td>{{ $item->folder_name }}</td>
                                            <td>
                                                <a class="btn btn-sm btn-info me-1"
                                                    href="{{ route('media.gallery.folder.view', $item->id) }}"><i
                                                        class="fa fa-eye"></i></a>
                                                {{-- @isPermission('board.delete') --}}
                                                <a class="btn btn-danger btn-sm me-2" href="javascript:void(0);"
                                                    onclick="confirmDelete('{{ route('media.gallery.delete', $item->id) }}')">
                                                    <i class="fa fa-trash"></i></a>
                                                {{-- @endisPermission --}}

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-right text-right">
                            {!! $folderListing->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
                                {{-- <div class="col-md-12 col-sm-12 col-xs-12 mt-3">
                                    <label class="form-label" for="folder_color">Select Folder Color</label>
                                    <input type="color" class="form-control" id="folder_color" value="#DBF8EA"
                                        name="folder_color" required>
                                </div> --}}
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
@endsection
