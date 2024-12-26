@extends('schoolPortal.layouts.master')
@section('content')
    @php
        $flag = 0;
        $heading = 'Add Student';
        if (isset($data) && !empty($data)) {
            $flag = 1;
            $heading = 'View/Edit Student Details';
        }
    @endphp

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
                        <h5 class="fw-semibold">Student Manager</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                            been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                            galley of type and scrambled it to make a type specimen book. It has survived not only five
                            centuries, but also the leap into electronic typesetting, remaining essentially unchanged
                        </p>
                        <a href="#addStudent" data-bs-toggle="offcanvas" class="btn btn-primary-gradient rounded-1 ">Add
                            Student</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="teacherRighr position-relative">
                        <img src="{{ asset('frontend/images/student-manager-img.svg') }}" alt=""
                            class="teacherImg studentImg">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="teacherTable">
                    <div class="headerTbl">
                        <h6 class="m-0">Student Manager</h6>
                        <div class="teacherrightTable">
                            <div class="tableSearch">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by Name">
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
                                    <li><a class="dropdown-item" href="#">Active Students</a></li>
                                    <li><a class="dropdown-item" href="#">Inactive Students</a></li>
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
                                        <th>Admission No.</th>
                                        <th>Name</th>
                                        <th>Admission Date</th>
                                        <th>Class</th>
                                        <th>Access Code</th>
                                        <th>Parent's Mob. No.</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="studentTableBody studentTableBody2">
                                    @foreach ($students as $student)
                                        <tr data-id="{{ $student->id }}"
                                            data-admission_no="{{ $student->userAdditionalDetail->admission_no }}"
                                            data-name="{{ $student->name }}"
                                            data-admission_date="{{ \Carbon\Carbon::parse($student->studentDetails->doj)->format('Y-m-d') }}"
                                            data-class="{{ $student->studentDetails->class }}"
                                            data-section="{{ $student->studentDetails->section }}"
                                            data-parent_mobile_no="{{ $student->mobile_no }}"
                                            data-dob="{{ $student->studentDetails->dob }}">
                                            <td>{{ $student->userAdditionalDetail->admission_no }}</td>
                                            <td>
                                                <span class="nameTbl student-name"> <img
                                                        src="{{ asset('frontend/images/john-smith-img.jpg') }}"
                                                        alt="">{{ $student->name }}</span>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($student->studentDetails->doj)->format('d/m/Y') }}
                                            </td>
                                            <td>{{ App\Models\SchoolClass::where('id', $student->studentDetails->class)->value('name') }}
                                            </td>
                                            <td> </td>
                                            <td>{{ $student->mobile_no }}</td>
                                            <td><span class="activeTxt"> Active</span></td>
                                            <td>

                                                <div class="dropdown">
                                                    <button class="bg-transparent border-0 p-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <img src="{{ asset('frontend/images/action-icon.svg') }}"
                                                            alt="" width="28">
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item viewEditStudent edit-student-btn"
                                                                id="edit-student-btn" href="#addStudent"
                                                                data-bs-toggle="offcanvas"
                                                                data-id="{{ $student->id }}">View/Edit Student
                                                                Details</a>
                                                        </li>
                                                        <li><a class="dropdown-item" href="#statusMdl"
                                                                data-bs-toggle="modal">Active/Inactive Student</a></li>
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
                        <div class="customPagination mt-4">
                            <ul class="pagination">
                                <li class="page-item {{ $students->onFirstPage() ? 'disabled' : '' }} previous-item">
                                    <a class="page-link" href="{{ $students->previousPageUrl() }}">
                                        <span><img src="{{ asset('frontend/images/arrowprw.svg') }}"
                                                width="6"></span>
                                    </a>
                                </li>

                                @foreach ($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $students->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                <li class="page-item {{ $students->hasMorePages() ? '' : 'disabled' }} next-item">
                                    <a class="page-link" href="{{ $students->nextPageUrl() }}">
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

    <div class="offcanvas offcanvas-end" id="logsView">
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

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addStudent" tabindex="-1"
        style="{{ $errors->any() ? 'display: block;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-heading fs-6 fw-semibold">Add Student</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            @livewire('school-bulk-upload', ['roles' => $roles, 'roleName' => 'school_student'])
            <hr class="form-divider">

            {{ Form::open(['url' => route('sp.student.save'), 'id' => 'add-plan-form', 'class' => 'row g-3']) }}
            {{ Form::hidden('role', 'school_student') }}
            {{ Form::hidden('id', '', ['id' => 'student_id_field']) }}

            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('admission_no', 'Admission No.') !!} <b>*</b>
                            {!! Form::text('admission_no', old('admission_no', $userData->userAdditionalDetail->admission_no ?? null), [
                                'class' => 'form-control qualification ' . ($errors->has('admission_no') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('admission_no')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('admission_date', 'Admission Date') !!} <b>*</b>
                            {!! Form::text('admission_date', $userData->studentDetails->admission_date ?? null, [
                                'class' => 'form-control dateBirth ' . ($errors->has('admission_date') ? 'is-invalid' : ''),
                                'id' => 'datepicker1',
                                'placeholder' => 'Select date',
                            ]) !!}
                            @error('admission_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('name', 'Name') !!} <b>*</b>
                            {!! Form::text('name', old('name', $userData->name ?? null), [
                                'class' => 'form-control ' . ($errors->has('name') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter here',
                            ]) !!}
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('dob', 'DOB') !!} <b>*</b>
                            {!! Form::text('dob', old('dob', $userData->studentDetails->dob ?? null), [
                                'class' => 'form-control dateBirth ' . ($errors->has('dob') ? 'is-invalid' : ''),
                                'id' => 'datepicker',
                                'placeholder' => 'Select date',
                            ]) !!}
                            @error('dob')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('class', 'Select Class') !!} <b>*</b>
                            {!! Form::select('class', $classes, old('class', $userData->studentDetails->class ?? null), [
                                'class' => 'form-select ' . ($errors->has('class') ? 'is-invalid' : ''),
                                'placeholder' => 'Select',
                            ]) !!}
                            @error('class')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('section', 'Select Section') !!} <b>*</b>
                            {!! Form::select(
                                'section',
                                config('constants.SUBSCRIPTION_PLAN_TYPES'),
                                old('section', $userData->studentDetails->section ?? null),
                                [
                                    'class' => 'form-select ' . ($errors->has('section') ? 'is-invalid' : ''),
                                    'placeholder' => 'Select',
                                ],
                            ) !!}
                            @error('section')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            {!! Form::label('parent_mobile_no', 'Parent/Guardian Mobile No.') !!} <b>*</b>
                            {!! Form::text(
                                'parent_mobile_no',
                                old('parent_mobile_no', $userData->studentDetails->emergency_contact_phone ?? null),
                                [
                                    'class' => 'form-control mobile ' . ($errors->has('parent_mobile_no') ? 'is-invalid' : ''),
                                    'placeholder' => 'Enter here',
                                ],
                            ) !!}
                            @error('parent_mobile_no')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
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
        {{ Form::close() }}
    </div>

    <div class="offcanvas offcanvas-end " id="editStudent">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">View/Edit Student Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Admission No. <b>*</b></label>
                            <input type="text" class="form-control qualification" value="ABC123456">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Admission Date <b>*</b></label>
                            <input type="text" class="form-control dateBirth" value="23/10/2023">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Name <b>*</b></label>
                            <input type="text" class="form-control" value="Sandeep Mishra">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>DOB <b>*</b></label>
                            <input type="text" class="form-control dateBirth" id="datepicker1"
                                placeholder="08/12/2005">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Update Class <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>7th class</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Update Section <b>*</b></label>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>A</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Parent/Guardian Mobile no. <b>*</b></label>
                            <input type="text" class="form-control mobile" value="9562102125">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>View Access code <b>*</b></label>
                            <input type="text" class="form-control code" value="12452">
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
                        <lottie-player src="../images/study-idea.json" loop="" autoplay=""
                            style="width: 130px;height: 130px;margin: auto;" background="transparent"></lottie-player>
                        <h6 class="fw-semibold">Are you sure !</h6>
                        <p>Do you want to update the teacher's status from Inactivate to Activate ?</p>
                        <button type="button" class="btn btn-primary-gradient rounded-1"
                            data-bs-target="#studentInactive" data-bs-toggle="modal">Yes</button>
                        <div>
                            <button type="button" class="btn btnNo">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="studentInactive">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 align-items-baseline">
                    <div>
                        <h6 class="modal-title fw-semibold">Inactive Student</h6>
                        <p>Enter inactive date for changing the status of student from active to Inactive.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="">
                        <div class="formPanel">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group bginput mb-3">
                                        <label>Enter Date</label>
                                        <input type="text" class="form-control dateBirth" value="Select date">
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="button" class="btn btn-primary-gradient rounded-1">Submit</button>
                                <div>
                                    <button type="button" class="btn btnNo">Back</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-student-btn');
            const offcanvasTitle = document.querySelector('.offcanvas-heading');
            console.log(document.getElementById('student_id_field').value);

            editButtons.forEach(function(btn) {
                btn.addEventListener('click', function(event) {
                    const studentRow = event.target.closest('tr');
                    const studentId = studentRow.getAttribute('data-id');

                    offcanvasTitle.textContent = 'View/Edit Student';

                    document.getElementById('student_id_field').value = studentId;
                    document.querySelector('input[name="admission_no"]').value = studentRow.dataset
                        .admission_no || '';
                    document.querySelector('input[name="name"]').value = studentRow.dataset.name ||
                        '';
                    document.querySelector('input[name="admission_date"]').value = studentRow
                        .dataset.admission_date || '';
                    document.querySelector('input[name="dob"]').value = studentRow.dataset.dob ||
                    '';
                    document.querySelector('select[name="class"]').value = studentRow.dataset
                        .class || '';
                    document.querySelector('select[name="section"]').value = studentRow.dataset
                        .section || '';
                    document.querySelector('input[name="parent_mobile_no"]').value = studentRow
                        .dataset.parent_mobile_no || '';

                    document.querySelector('input[name="student_id"]').value = studentRow.dataset
                        .id || '';
                });
            });

            // form.addEventListener('submit', function () {
            //     if (!document.getElementById('student_id_field').value) {
            //         document.getElementById('student_id_field').remove();
            //     }
            // });
        });
    </script>

    <script>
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

        $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Placeholder",
            // allowHtml: true,
            allowClear: true,
            tags: true // создает новые опции на лету
        });


        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                $('#studentTableBody tr').each(function() {
                    var studentName = $(this).find('.student-name').text().toLowerCase();
                    if (studentName.indexOf(searchTerm) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (document.querySelector('.offcanvas.show')) {
            const offcanvasBackdrop = document.createElement('div');
            offcanvasBackdrop.classList.add('offcanvas-backdrop', 'fade', 'show');
            document.body.appendChild(offcanvasBackdrop);

            // Ensure the offcanvas-body is scrollable
            const offcanvasBody = document.querySelector('.offcanvas-body');
            if (offcanvasBody) {
                offcanvasBody.style.overflowY = 'auto';
            }
        }
    });
</script>
