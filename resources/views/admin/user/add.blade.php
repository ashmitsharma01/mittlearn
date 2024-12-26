@extends('admin.layouts.master')
@section('content')
    @php
        $flag = 0;
        $hidebutton = null;
        $heading = 'Add';
        if (isset($data) && !empty($data)) {
            $flag = 1;
            $heading = isset($viewOnly) ? 'View' : 'Update';
            $hidebutton = @isset($viewOnly) ? $viewOnly : null;
        }
    @endphp

    <div>
        <div class="pagetitle">
            <h1>{{ $heading }} User</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active">User</li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    @if ($flag != 1)
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-0">Bulk Upload Users</h5>
                                <hr class="form-divider mt-0">

                                @livewire('user-bulk-upload', ['roles' => $roles])

                                <!-- Bulk Upload Status/Feedback -->
                                @if (session()->has('errorMsg'))
                                    <div class="alert alert-danger mt-3">
                                        {{ session('errorMsg')[0] }}
                                    </div>
                                @elseif (session()->has('successMsg'))
                                    <div class="alert alert-success mt-3">
                                        {{ session('successMsg') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <div class="d-md-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">User Info</h5>
                            </div>
                            <hr class="form-divider mt-0">
                            @if ($flag == 1)
                                {{ Form::model($data, ['url' => route('user.save'), 'id' => 'edit-plan-form', 'class' => 'row g-3', 'enctype' => 'multipart/form-data']) }}
                                {{ Form::hidden('id', $data->id) }}
                            @else
                                {{ Form::open(['url' => route('user.save'), 'id' => 'add-plan-form', 'class' => 'row g-3', 'enctype' => 'multipart/form-data']) }}
                            @endif

                            @livewire('role-form', ['roles' => $roles, 'users' => $users, 'boards' => $boards, 'mediums' => $mediums, 'classes' => $classes, 'cities' => $cities, 'states' => $states, 'userData' => $data ?? null, 'school_classes' => $school_assigned_class ?? null, 'flag' => $flag, 'viewOnly' => $viewOnly ?? false])

                            @if (!$hidebutton)
                                <div class="col-sm-12 text-end">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" class="btn btn-secondary" onclick="window.location.reload();">Reset</button>
                                </div>
                            @endif

                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        function downloadSampleFile(roleKey) {
            //     const downloadUrl = `{{ route('user.download.sample', ['roleKey' => ':roleKey']) }}`.replace(':roleKey', roleKey);
            const downloadUrl = `/admin/sample-files/${roleKey}-sample-file.xlsx`;
            window.location.href = downloadUrl;
        }
    </script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 with custom checkboxes
            document.addEventListener('DOMContentLoaded', function() {
                const multiSelect = document.getElementById('multiSelect');
            });

        });
    </script>
    <script>
        $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Select",
            allowClear: false,
            tags: true
        });
    </script>
@endsection
