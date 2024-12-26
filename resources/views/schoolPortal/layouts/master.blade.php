<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mittlearn</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
    <!-- Include in your layout file -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="{{ asset('admin/vendor/sweetalert2-7.0.0/sweetalert2.css') }}" rel="stylesheet">


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/custom.css') }}" rel="stylesheet">
    <script type="text/javascript" src="{{ asset('frontend/js/init.js') }}"></script>
    <script>
        var base_url = "{{ url('/') . '/' }}";
        var csrf_token = "{{ csrf_token() }}";
    </script>
</head>

<body style="background-color: #F9F9F9;">

    @include('schoolPortal.layouts.header')

    @include('schoolPortal.layouts.sidebar')


    <main id="main" class="main">

        {{-- @yield('breadcrumb') --}}
        @yield('content')
    </main>
    <script src="{{ asset('frontend/js/script.js') }}"></script>
    <script src="{{ asset('admin/vendor/sweetalert2-7.0.0/sweetalert2.min.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(function() {
            $("#datepicker").datepicker();
            $("#datepicker1").datepicker();
        });
    </script>

    <div class="modal fade" id="profile">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content border-0 rounded-1">
                <div class="modal-body p-0">
                    <div class="profileMain">
                        <div class="profileSidebar ">
                            <div class="profileUpload">
                                <figure class="position-relative m-0">
                                    <img id="profileImage"
                                        src="{{ Auth::user()->image ? Storage::url('uploads/user/profile_image/' . Auth::user()->image) : asset('frontend/images/default-image.jpg') }}"
                                        alt="Profile Image">
                                    <label for="profileHeader" class="contentprf">
                                        <div class="text-white">
                                            <img src="{{ asset('frontend/images/edit-upload.svg') }}"
                                                class="d-block mx-auto mb-3" alt="" width="14">
                                            Click to change profile <br> Image
                                        </div>
                                        <input type="file" name="image" id="profileHeader" class="d-none"
                                            accept="image/*">
                                    </label>
                                </figure>
                            </div>
                            <ul class="nav nav-pills flex-column mb-3 profileTabs">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="pill"
                                        data-bs-target="#schoolDetails" type="button"><img
                                            src="{{ asset('frontend/images/school-details-icon.svg') }}" alt=""
                                            width="14" class="me-3">School Details</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#addressDetails"
                                        type="button"><img
                                            src="{{ asset('frontend/images/address-details-icon.svg') }}"
                                            alt="" width="12" class="me-3">Address Details</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#passwordChange"
                                        type="button"><img
                                            src="{{ asset('frontend/images/password-change-icon.svg') }}"
                                            alt="" width="16" class="me-3">Password Change</button>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('logout') }}"><button class="nav-link text-danger"
                                            type="button"><img src="{{ asset('frontend/images/logout-icon.svg') }}"
                                                alt="" width="14" class="me-3">Log
                                            out</button></a>
                                </li>
                            </ul>
                        </div>
                        <div class="profileRight">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="schoolDetails">
                                    <h1 class="modal-title fs-4 fw-semibold">School Details</h1>
                                    <div class="formPanel">
                                        {{--  <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>School Name</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->name ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Parent School Name</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->parent_school_name ?? '' }}">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Email</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->email ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Website</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->website ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Decision Maker Name</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->decision_maker ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Decision Maker Mobile No</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->decision_maker_mobile_no ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Decision Maker Role</label>
                                                    <select class="form-select" aria-label="Default select example">
                                                        <option selected="">
                                                            {{ $currentUser->userAdditionalDetail->decision_maker_role ?? '' }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>School Board</label>
                                                    <select class="form-select" aria-label="Default select example">
                                                        <option selected="">
                                                            {{ $currentUser->userAdditionalDetail->school_board ?? '' }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>School Medium</label>
                                                    <select class="form-select" aria-label="Default select example">
                                                        <option selected="">
                                                            {{ $currentUser->userAdditionalDetail->school_medium ?? '' }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Strength</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->strength ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Grade</label>
                                                    <select class="form-select" aria-label="Default select example">
                                                        <option selected="">
                                                            {{ $currentUser->userAdditionalDetail->grade ?? '' }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group  mb-3">
                                                    <label>School Affiliation Number/PAN number</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->school_affiliation_no ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>School Registration Number</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->userAdditionalDetail->school_registration_no ?? '' }}">
                                                </div>
                                            </div>
                                        </div>  --}}
                                        {!! Form::open(['url' => route('sp.update.profile.details'), 'method' => 'post']) !!}
                                        @csrf
                                        {!! Form::hidden('id', $currentUser->id ?? '') !!}
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('school_name', 'School Name') !!}
                                                    {!! Form::text('school_name', $currentUser->schoolDetails->name ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('parent_school_name', 'Parent School Name') !!}
                                                    {!! Form::text('parent_school_name', $currentUser->userAdditionalDetail->parent_school_name ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('email', 'Email') !!}
                                                    {!! Form::text('email', $currentUser->email ?? '', ['class' => 'form-control readonly', 'readonly']) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('website', 'Website') !!}
                                                    {!! Form::text('website', $currentUser->userAdditionalDetail->website ?? '', [
                                                        'class' => 'form-control',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('decision_maker', 'Decision Maker Name') !!}
                                                    {!! Form::text('decision_maker', $currentUser->userAdditionalDetail->decision_maker ?? '', [
                                                        'class' => 'form-control ',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('decision_maker_mobile_no', 'Decision Maker Mobile No') !!}
                                                    {!! Form::text('decision_maker_mobile_no', $currentUser->userAdditionalDetail->decision_maker_mobile_no ?? '', [
                                                        'class' => 'form-control',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('decision_maker_role', 'Decision Maker Role') !!}
                                                    {!! Form::text('decision_maker_role', $currentUser->userAdditionalDetail->decision_maker_role ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly' => true,
                                                    ]) !!}
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('school_board', 'School Board') !!}
                                                    {!! Form::text('school_board', $currentUser->userAdditionalDetail->school_board ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly' => 'readonly', // Makes the field read-only
                                                    ]) !!}
                                                </div>
                                            </div>

                                            @php
                                                $mediumData = explode(
                                                    ',',
                                                    $currentUser->userAdditionalDetail->school_medium ?? '',
                                                );
                                            @endphp
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('school_medium', 'School Medium') !!}
                                                    {!! Form::select('school_medium[]', $schoolMediumOptions, $mediumData, [
                                                        'class' => 'form-select',
                                                        'id' => 'multiSelect',
                                                        'multiple' => 'multiple',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('strength', 'Strength') !!}
                                                    {!! Form::text('strength', $currentUser->userAdditionalDetail->strength ?? '', [
                                                        'class' => 'form-control',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            {{--  <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('grade', 'Grade') !!}
                                                    {!! Form::select('grade', [], $currentUser->userAdditionalDetail->grade ?? '', [
                                                        'class' => 'form-select',
                                                        'readonly',
                                                    ]) !!}
                                                </div>
                                            </div>  --}}
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('school_affiliation_no', 'School Affiliation Number/PAN Number') !!}
                                                    {!! Form::text('school_affiliation_no', $currentUser->userAdditionalDetail->school_affiliation_no ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('school_registration_no', 'School Registration Number') !!}
                                                    {!! Form::text('school_registration_no', $currentUser->userAdditionalDetail->school_registration_no ?? '', [
                                                        'class' => 'form-control readonly',
                                                        'readonly',
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-center my-2 mt-4">
                                            <button type="submit"
                                                class="btn btn-primary-gradient fs-7 rounded-2 w-75">Submit</button>
                                        </div>
                                        {!! Form::close() !!}
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="addressDetails">
                                    <h1 class="modal-title fs-4 fw-semibold">Address Details</h1>
                                    <div class="formPanel">
                                        {{--  <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Pin Code</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->postal_code ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>State</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->state ?? '' }}">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>District</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->city ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Address</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->address ?? '' }}">
                                                </div>
                                            </div>
                                             <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Address line 2</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->name ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Landmark</label>
                                                    <input type="text" readonly class="form-control"
                                                        value="{{ $currentUser->schoolDetails->name ?? '' }}">
                                                </div>
                                            </div> 

                                        </div>  --}}
                                        {!! Form::open(['url' => route('sp.update.profile.address'), 'method' => 'post']) !!}
                                        @csrf
                                        {!! Form::hidden('id', $currentUser->id ?? '') !!}
                                        @php
                                            $cities = App\Models\City::pluck('city', 'id');
                                            $states = App\Models\State::pluck('name', 'id');
                                        @endphp
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('postal_code', 'Pin Code') !!}
                                                    {!! Form::text('postal_code', $currentUser->schoolDetails->postal_code ?? '', [
                                                        'class' => 'form-control',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('state', 'State') !!} <b>*</b>
                                                    {{ Form::select('state', $states, old('state', $currentUser->schoolDetails->state ?? null), [
                                                        'class' => 'form-select',
                                                        'placeholder' => 'Select',
                                                        'id' => 'state-select',
                                                    ]) }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('city', 'District') !!} <b>*</b>
                                                    {{ Form::select('city', $cities, old('state', $currentUser->schoolDetails->city ?? null), [
                                                        'class' => 'form-select',
                                                        'placeholder' => 'Select',
                                                        'id' => 'city-select',
                                                    ]) }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    {!! Form::label('address', 'Address') !!}
                                                    {!! Form::text('address', $currentUser->schoolDetails->address ?? '', [
                                                        'class' => 'form-control',
                                                    ]) !!}
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-center my-2 mt-4">
                                                <button type="submit"
                                                    class="btn btn-primary-gradient fs-7 rounded-2 w-75">Submit</button>
                                            </div>
                                        </div>
                                        {!! Form::close() !!}

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="passwordChange">
                                    <h1 class="modal-title fs-4 fw-semibold">Change Password</h1>
                                    <div class="formPanel">
                                        <form method="post" action="{{ route('sp.change.password') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group mb-3">
                                                        <label>Current Password</label>
                                                        <div class="position-relative">
                                                            <input type="password"
                                                                class="form-control @error('password') is-invalid @enderror"
                                                                id="password" name="password"
                                                                placeholder="Enter current Password">
                                                            <span class="eyeInput eye_icon" data-id="password">
                                                                <i class="bi bi-eye-slash"></i>
                                                            </span>
                                                        </div>
                                                        @error('password')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group mb-3">
                                                        <label>Enter New Password</label>
                                                        <div class="position-relative">
                                                            <input
                                                                class="form-control @error('password') is-invalid @enderror"
                                                                type="password" name="newpassword" id="newpassword"
                                                                required placeholder="Enter New Password">
                                                            @if (session('error'))
                                                                <span>
                                                                    <label
                                                                        class="error">{{ session('error') }}</label>
                                                                </span>
                                                            @endif
                                                            <span class="eyeInput eye_icon" data-id="newpassword">
                                                                <i class="bi bi-eye-slash"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group mb-3">
                                                        <label>Confirm New Password</label>
                                                        <div class="position-relative">
                                                            <input class="form-control" type="password"
                                                                name="newpassword_confirmation"
                                                                id="newpassword_confirmation" required
                                                                placeholder="Confirm New Password">
                                                            @if (session('error'))
                                                                <span>
                                                                    <label
                                                                        class="error">{{ session('error') }}</label>
                                                                </span>
                                                            @endif
                                                            <span class="eyeInput eye_icon"
                                                                data-id="newpassword_confirmation">
                                                                <i class="bi bi-eye-slash"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 text-center my-2 mt-4">
                                                    <button type="submit"
                                                        class="btn btn-primary-gradient fs-7 rounded-2 w-75">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            $('#multiSelect').select2({
                placeholder: "--Select--",
                allowClear: true
            });
        });
    </script>

    <script>
        document.getElementById('profileHeader').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('profile_image', file);

                // Show a temporary preview of the uploaded image
                const previewImage = document.getElementById('profileImage');
                previewImage.src = URL.createObjectURL(file);

                // Make AJAX request to upload the file
                fetch('{{ route('sp.upload.profile.image') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: formData,
                    })
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            // Force the browser to reload the image with the new file
                            const timestamp = new Date().getTime(); // Unique timestamp
                            previewImage.src = data.filePath + '?t=' + timestamp;

                            alert('Profile image updated successfully!');
                        } else {
                            alert('Failed to upload profile image. Please try again.');
                        }
                    })
                    .catch((error) => {
                        console.error('Error:', error);
                        alert('Something went wrong. Please try again later.');
                    });
            }
        });


        $(".eye_icon").click(function() {
            const id = $(this).data("id");
            const $icon = $(this).find("i"); // Select the Bootstrap icon

            if ("password" == $("#" + id).attr("type")) {
                $("#" + id).prop("type", "text");
                $icon.removeClass("bi-eye-slash").addClass("bi-eye"); // Change to 'eye-slash'
            } else {
                $("#" + id).prop("type", "password");
                $icon.removeClass("bi-eye").addClass("bi-eye-slash"); // Revert to 'eye'
            }
        });
    </script>
    <script>
        $(function() {
            $("#datepicker").datepicker();
        });
        $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Select",
            allowClear: false,
            tags: true
        });


        $('.toggleBtn').click(function() {
            $('body').toggleClass("open-sidebar");
        });

        $('.alertList').slick({
            autoplay: true,
            slidesToShow: 1,
            arrows: false,
            dots: false,
            autoplaySpeed: 0,
            speed: 15000,
            cssEase: 'linear',
            variableWidth: true,
        });

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
    </script>
    {{-- <script>
        var globalVar = {
            page: 'state-city',
        };
    </script> --}}
    <script>
        $(document).ready(function() {
            $('#state-select').on('change', function() {
                var stateId = $(this).val();
                $('#city-select').html('<option value="">Select</option>');
                if (stateId) {
                    var url = "{{ route('sp.getCities', ':state') }}".replace(':state', stateId);
                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(data) {
                            if (data && Object.keys(data).length > 0) {
                                $.each(data, function(id, name) {
                                    $('#city-select').append('<option value="' + id +
                                        '">' + name + '</option>');
                                });
                            } else {
                                $('#city-select').html(
                                    '<option value="">No cities available</option>');
                            }
                        },
                    });
                }
            });
        });
    </script>
</body>

</html>
