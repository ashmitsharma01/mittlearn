@extends('schoolPortal.layouts.master')
@section('content')
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-octagon me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="dashboardMain">
        <div class="alertsSec cardBox mb-3">
            <h3 class="fs-6 fw-regular d-flex align-items-center gap-1 mb-0"><img
                    src="{{ asset('frontend/images/alert.svg') }}" alt="" width="15">Alerts</h3>
            <div class="alertList">
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
            </div>
        </div>

        <div class="cardBox teacherMain py-md-4  mb-3">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <div class="teacherLeft">
                        <h5 class="fw-semibold">Teacher Manager</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                            been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                            galley of type and scrambled it to make a type specimen book. It has survived not only five
                            centuries, but also the leap into electronic typesetting, remaining essentially unchanged
                        </p>
                        <a href="#addTeacher" data-bs-toggle="offcanvas" class="btn btn-primary-gradient rounded-1 ">Add
                            Teacher</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="teacherRighr position-relative">
                        <img src="{{ asset('frontend/images/teacher-manager-img.svg') }}" alt="" class="teacherImg">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="teacherTable">
                    <div class="headerTbl">
                        <h6 class="m-0">Teacher Manager</h6>
                        <div class="teacherrightTable">
                            <div class="tableSearch">
                                <input type="text" class="form-control" placeholder="Search">
                            </div>
                            <div class="dropdown">
                                <button class="bg-transparent border-0 p-0 " type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <span data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Sort"> <img
                                            src="../images/sort-icon.svg') }}" alt=""> </span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Sort A to Z</a></li>
                                    <li><a class="dropdown-item" href="#">Sort Z to A</a></li>
                                </ul>
                            </div>
                            <div class="dropdown">
                                <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <span data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Filter">
                                        <img src="{{ asset('frontend/images/filter-icon.svg') }}" alt=""></span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Subject</a></li>
                                    <li><a class="dropdown-item" href="#">Class</a></li>
                                    <li><a class="dropdown-item" href="#">Active Teachers</a></li>
                                    <li><a class="dropdown-item" href="#">Inactive Teachers</a></li>
                                </ul>
                            </div>
                            <button class="bg-transparent border-0 p-0" type="button">
                                <span data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Download"> <img
                                        src="../images/download-icon.svg') }}" alt=""></span>
                            </button>
                        </div>
                    </div>
                    <div class="px-3 py-2">
                        <div class="table-responsive tbleDiv ">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        {{-- <th>Subject</th> --}}
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Status</th>
                                        <th>Address</th>
                                        <th>Hire Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="teacherTableBody2">

                                    @foreach ($teachers as $teacher)
                                        <tr
                                            {{-- data-id="{{ $teacher->id }}"
                                            data-name="{{ $teacher->name }}"
                                            data-last_name="{{ $teacher->userAdditionalDetail->last_name }}"
                                            data-gender="{{ $teacher->userAdditionalDetail->gender }}"
                                            data-dob="{{ \Carbon\Carbon::parse($teacher->userAdditionalDetail->dob)->format('Y-m-d') }}"
                                            data-email="{{ $teacher->email }}"
                                            data-age="{{ $teacher->userAdditionalDetail->age }}"
                                            data-mobile_no="{{ $teacher->mobile_no }}"
                                            data-address="{{ $teacher->userAdditionalDetail->address }}"
                                            data-country="{{ $teacher->userAdditionalDetail->country }}"
                                            data-state="{{ $teacher->userAdditionalDetail->state }}"
                                            data-city="{{ $teacher->userAdditionalDetail->city }}"
                                            data-qualification="{{ $teacher->userAdditionalDetail->qualification }}"
                                            data-subject[]="{{ $teacher->userAdditionalDetail->subject }}"
                                            data-class[]="{{ $teacher->userAdditionalDetail->class }}"
                                            data-experience="{{ $teacher->userAdditionalDetail->experience }}" --}}
                                            >
                                            <td>
                                                <span class="nameTbl"> <img
                                                        src="{{ asset('frontend/images/john-smith-img.jpg') }}"
                                                        alt="">{{ $teacher->name }}
                                                    {{ $teacher->userAdditionalDetail->last_name }}</span>
                                            </td>
                                            {{-- <td>Mathematics</td> --}}
                                            <td><span data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                    data-bs-title="{{ $teacher->email }}">{{ $teacher->email }}</span></td>
                                            <td>{{ $teacher->mobile_no }}</td>
                                            <td><span class="activeTxt"> Active</span></td>
                                            <td><span data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                    data-bs-title="{{ $teacher->address }}">
                                                    {{ $teacher->userAdditionalDetail->address }}</span></td>
                                            <td>{{ \Carbon\Carbon::parse($teacher->created_at)->format('d/m/Y') }}</td>

                                            <td>
                                                <div class="dropdown">
                                                    <button class="bg-transparent border-0 p-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <img src="{{ asset('frontend/images/action-icon.svg') }}"
                                                            alt="" width="28">
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item viewEditTeacher edit-teacher-btn" href="#addTeacher"
                                                                data-bs-toggle="offcanvas" data-id="{{ $teacher->id }}">Edit Details</a></li>
                                                        <li><a class="dropdown-item" href="#statusMdl"
                                                                data-bs-toggle="modal">Active/Inactive/Teacher</a>
                                                        </li>
                                                        <li><a class="dropdown-item" href="#logsView"
                                                                data-bs-toggle="offcanvas">View Active/Inactive Logs</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- <div class="customPagination mt-4">
                            <ul class="pagination">
                                <li class="page-item previous-item">
                                    <a class="page-link" href="javascript:void(0);">
                                        <span><img src="{{ asset('frontend/images/arrowprw.svg') }}" width="6"></span>
                                    </a>
                                </li>
                                <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
                                <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                                <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                                <li class="page-item"><a class="page-link p-2" href="javascript:void(0);"><img
                                            src="../images/threedot.svg') }}" alt="" width="36"></a></li>
                                <li class="page-item next-item">
                                    <a class="page-link" href="javascript:void(0);">
                                        <span><img src="{{ asset('frontend/images/arrownxt.svg') }}" width="6"></span>
                                    </a>
                                </li>
                            </ul>
                        </div> --}}


                        <div class="customPagination mt-4">
                            <ul class="pagination">
                                <li class="page-item {{ $teachers->onFirstPage() ? 'disabled' : '' }} previous-item">
                                    <a class="page-link" href="{{ $teachers->previousPageUrl() }}">
                                        <span><img src="{{ asset('frontend/images/arrowprw.svg') }}"
                                                width="6"></span>
                                    </a>
                                </li>

                                @foreach ($teachers->getUrlRange(1, $teachers->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $teachers->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                <li class="page-item {{ $teachers->hasMorePages() ? '' : 'disabled' }} next-item">
                                    <a class="page-link" href="{{ $teachers->nextPageUrl() }}">
                                        <span><img src="{{ asset('frontend/images/arrownxt.svg') }}"
                                                width="6"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>




                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addTeacher" tabindex="-1"
        style="{{ $errors->any() ? 'display: block;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-heading fs-6 fw-semibold">Add Teacher</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            @livewire('school-bulk-upload', ['roles' => $roles, 'roleName' => 'school_teacher'])
            <hr class="form-divider">


            {{ Form::open(['url' => route('sp.teacher.save'), 'id' => 'add-plan-form', 'class' => 'row g-3']) }}
            {{ Form::hidden('role', 'teacher') }}
            {{ Form::hidden('userId', '') }}

            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('name', 'First Name') !!} <b>*</b>
                            {!! Form::text('name', old('name'), [
                                'class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('last_name', 'Last Name') !!} <b>*</b>
                            {!! Form::text('last_name', old('last_name'), [
                                'class' => 'form-control' . ($errors->has('last_name') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('gender', 'Gender') !!} <b>*</b>
                            {{ Form::select(
                                'gender',
                                config('constants.GENDER'),
                                old('gender', $userData->userAdditionalDetail->gender ?? null),
                                [
                                    'class' => 'form-select' . ($errors->has('gender') ? ' is-invalid' : ''),
                                    'placeholder' => 'Select',
                                ],
                            ) }}
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('dob', 'DOB') !!} <b>*</b>
                            {!! Form::text('dob', old('dob', $userData->userAdditionalDetail->dob ?? null), [
                                'class' => 'form-control dateBirth' . ($errors->has('dob') ? ' is-invalid' : ''),
                                'id' => 'datepicker',
                                'placeholder' => 'DOB',
                            ]) !!}
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('email', 'Enter Email') !!} <b>*</b>
                            {!! Form::text('email', old('email'), [
                                'class' => 'form-control email' . ($errors->has('email') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('mobile_no', 'Mobile No.') !!} <b>*</b>
                            {!! Form::number('mobile_no', old('mobile_no'), [
                                'class' => 'form-control mobile' . ($errors->has('mobile_no') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('mobile_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('age', 'Age') !!} <b>*</b>
                            {!! Form::number('age', old('age'), [
                                'class' => 'form-control' . ($errors->has('age') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            {!! Form::label('address', 'Address') !!} <b>*</b>
                            {!! Form::textarea('address', old('address'), [
                                'class' => 'form-control' . ($errors->has('address') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                                'rows' => '1',
                            ]) !!}
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('country', 'Country') !!} <b>*</b>
                            {{ Form::select(
                                'country',
                                ['india' => 'India'], // Options list
                                old('country', $userData->userAdditionalDetail->country ?? null), // Default value or previously selected value
                                [
                                    'class' => 'form-select' . ($errors->has('country') ? ' is-invalid' : ''),
                                    'placeholder' => 'Select',
                                ],
                            ) }}
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('state', 'State') !!} <b>*</b>
                            {{ Form::select(
                                'state',
                                $states, // Dynamic states array
                                old('state', $userData->userAdditionalDetail->state ?? null), // Pre-fill value or old input
                                [
                                    'class' => 'form-select' . ($errors->has('state') ? ' is-invalid' : ''),
                                    'placeholder' => 'Select',
                                    'id' => 'state-select',
                                ],
                            ) }}
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('city', 'City') !!} <b>*</b>
                            {{ Form::select(
                                'city',
                                [], // This should be populated dynamically based on selected state
                                old('city', null), // Pre-fill value or retain old input
                                [
                                    'class' => 'form-select' . ($errors->has('city') ? ' is-invalid' : ''),
                                    'placeholder' => 'Select',
                                    'id' => 'city-select',
                                ],
                            ) }}
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('qualification', 'Qualification') !!} <b>*</b>
                            {!! Form::text('qualification', old('qualification'), [
                                'class' => 'form-control qualification' . ($errors->has('qualification') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                        </div>
                        @error('qualification')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('subject', 'Assign Subject') !!} <b>*</b>
                            <select name="subject[]" class="js-select2 form-select" multiple="multiple"
                                placeholder="Select">
                                @foreach ($subjects as $id => $name)
                                    <option value="{{ $id }}" data-badge="">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Assign Class <b>*</b></label>
                            <ul class="typeCheckList">
                                @foreach ($classes as $key => $item)
                                    <li>
                                        <div class="typeCheck">
                                            <input type="checkbox" id="class_{{ $key }}" name="class[]"
                                                value="{{ $key }}" class="d-none">
                                            <label for="class_{{ $key }}">
                                                <i class="bi bi-check-lg"></i>{{ $item }}
                                            </label>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @error('class')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>



                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            {!! Form::label('experience', 'Experience') !!} <b>*</b>
                            {!! Form::text('experience', null, [
                                'class' => 'form-control experience' . ($errors->has('experience') ? ' is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                        </div>
                        @error('experience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer">
            <div class="d-flex align-items-center justify-content-end gap-4">
                <button type="button" class="btn backbtn">Back</button>
                <button type="submit" class="btn btn-primary-gradient rounded-1">Submit</button>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end " id="editDetails">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">Edit Teacher Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>First Name <b>*</b></label>
                            <input type="text" class="form-control" value="John">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Last Name <b>*</b></label>
                            <input type="text" class="form-control" value="Smith">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Gender <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Select Gender</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>DOB <b>*</b></label>
                            <input type="text" class="form-control dateBirth" id="datepicker1" value="12/08/1987">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Enter Address <b>*</b></label>
                            <input type="text" class="form-control email" value="johnsmith12@gmail.com">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Mobile No. <b>*</b></label>
                            <input type="text" class="form-control mobile" value="9523012457">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Address <b>*</b></label>
                            <textarea class="form-control" placeholder="123 Block No. Malviya Nagar, Jaipur, Rajasthan, India"
                                style="height: 40px;"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>City <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Jaipur</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>State <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Rajasthan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Country <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>India</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Qualification <b>*</b></label>
                            <input type="text" class="form-control qualification"
                                value="Btech. B.Ed in Social Science Spe...">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group bginput mb-3">
                            <label>Assign Subject <b>*</b></label>
                            <select class="js-select2" multiple="multiple">
                                <option value="O1" data-badge="">Mathematics</option>
                                <option value="O2" data-badge="">Science</option>
                                <option value="O3" data-badge="">English</option>
                                <option value="O4" data-badge="">General Knowladge</option>
                                <option value="O5" data-badge="">Hindi</option>
                                <option value="O6" data-badge="">Social Studies</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Assign Class <b>*</b></label>
                            <ul class="typeCheckList">
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="improvementReq" name="leaveType" checked
                                            class="d-none">
                                        <label for="improvementReq"> <i class="bi bi-check-lg"></i> Nursery</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="k1" name="leaveType" class="d-none">
                                        <label for="k1"><i class="bi bi-check-lg"></i> K1 </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="k2" name="leaveType" class="d-none" checked>
                                        <label for="k2"><i class="bi bi-check-lg"></i> K2 </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class1" name="leaveType" class="d-none" checked>
                                        <label for="class1"><i class="bi bi-check-lg"></i> 1st Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class2" name="leaveType" class="d-none">
                                        <label for="class2"><i class="bi bi-check-lg"></i> 2nd Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class3" name="leaveType" class="d-none">
                                        <label for="class3"><i class="bi bi-check-lg"></i> 3rd Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class4" name="leaveType" class="d-none">
                                        <label for="class4"><i class="bi bi-check-lg"></i> 4th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class5" name="leaveType" class="d-none">
                                        <label for="class5"><i class="bi bi-check-lg"></i> 5th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class6" name="leaveType" class="d-none">
                                        <label for="class6"><i class="bi bi-check-lg"></i> 6th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class7" name="leaveType" class="d-none">
                                        <label for="class7">7th Class <i class="bi bi-check-lg"></i></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class8" name="leaveType" class="d-none">
                                        <label for="class8"><i class="bi bi-check-lg"></i> 8th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class9" name="leaveType" class="d-none">
                                        <label for="class9"><i class="bi bi-check-lg"></i> 9th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class10" name="leaveType" class="d-none">
                                        <label for="class10"><i class="bi bi-check-lg"></i> 10th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class11" name="leaveType" class="d-none">
                                        <label for="class11"><i class="bi bi-check-lg"></i> 11th Class </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="typeCheck">
                                        <input type="checkbox" id="class12" name="leaveType" class="d-none">
                                        <label for="class12"><i class="bi bi-check-lg"></i> 12th Class </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Experience <b>*</b></label>
                            <input type="text" class="form-control"
                                placeholder="+3 years Experience in teaching field.">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer">
            <div class="d-flex align-items-center justify-content-end gap-4">
                <button type="button" class="btn backbtn">Back</button>
                <button type="button" class="btn btn-primary-gradient rounded-1">Submit</button>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusMdl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="text-center">
                        <lottie-player src="{{ asset('frontend/images/study-idea.json') }}" loop=""
                            autoplay="" style="width: 130px;height: 130px;margin: auto;"
                            background="transparent"></lottie-player>
                        <h6 class="fw-semibold">Are you sure !</h6>
                        <p>Do you want to update the teacher's status from Activate to Inactivate ?</p>
                        <button type="button" class="btn btn-primary-gradient rounded-1">Yes</button>
                        <div>
                            <button type="button" class="btn btnNo">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="statusToggle">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="text-center">
                        <lottie-player src="{{ asset('frontend/images/study-idea.json') }}" loop=""
                            autoplay="" style="width: 130px;height: 130px;margin: auto;"
                            background="transparent"></lottie-player>
                        <h6 class="fw-semibold">Are you sure !</h6>
                        <p>Do you want to update the teacher's status from Inactivate to Activate ?</p>
                        <button type="button" class="btn btn-primary-gradient rounded-1">Yes</button>
                        <div>
                            <button type="button" class="btn btnNo">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end " id="logsView">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">View Active/Inactive Logs</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <ul class="logsUl">
                <li>
                    <div class="logsInner">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/account-created.svg') }}" alt="" width="36">
                        </figure>
                        <div>
                            <span>Teacher Account Created</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                15-01-2024 <b class="fw"> 12:45
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner deactivated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/deactivated-icon.svg') }}" alt=""
                                width="36">
                        </figure>
                        <div>
                            <span>Deactivated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-03-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner activated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/activated-icon.svg') }}" alt="" width="36">
                        </figure>
                        <div>
                            <span>Activated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-04-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner deactivated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/deactivated-icon.svg') }}" alt=""
                                width="36">
                        </figure>
                        <div>
                            <span>Deactivated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-03-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner activated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/activated-icon.svg') }}" alt="" width="36">
                        </figure>
                        <div>
                            <span>Activated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-04-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner deactivated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/deactivated-icon.svg') }}" alt=""
                                width="36">
                        </figure>
                        <div>
                            <span>Deactivated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-03-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner activated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/activated-icon.svg') }}" alt="" width="36">
                        </figure>
                        <div>
                            <span>Activated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-04-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner deactivated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/deactivated-icon.svg') }}" alt=""
                                width="36">
                        </figure>
                        <div>
                            <span>Deactivated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-03-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="logsInner activated">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/activated-icon.svg') }}" alt="" width="36">
                        </figure>
                        <div>
                            <span>Activated</span>
                            <strong><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="">
                                20-04-2024 <b class="fw"> 02:00
                                    PM</b></strong>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="offcanvas-footer">
            <div class="d-flex align-items-center justify-content-end gap-4">
                <button type="button" class="btn btn-secondary px-5 rounded-1">Back</button>

            </div>
        </div>
    </div>

    {{--  --}}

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
@endsection
{{-- <script>
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOMContentLoaded event fired');
        if (document.querySelector('.offcanvas.show')) {
            console.log('.offcanvas.show found');
            const offcanvasBackdrop = document.createElement('div');
            offcanvasBackdrop.classList.add('offcanvas-backdrop', 'fade', 'show');
            document.body.appendChild(offcanvasBackdrop);
        }
    });
</script> --}}
