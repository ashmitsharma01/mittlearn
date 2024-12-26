@extends('schoolPortal.layouts.master')
@section('content')
    <div class="dashboardMain">
        <div class="alertsSec cardBox mb-3 d-lg-none">
            <h3 class="fs-6 fw-regular d-flex align-items-center gap-1 mb-0"><img
                    src="{{ asset('frontend/images/alert.svg') }}" alt="" width="15">Alerts</h3>
            <div class="alertList">
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                {{--  <li class="breadcrumb-item"><a href="{{ route('sp.my.courses') }}">My Course</a></li>
                <li class="breadcrumb-item"><a href="{{ route('sp.class.subject') }}">Class Subjects</a></li>  --}}
                <li class="breadcrumb-item active" aria-current="page">Course Listing</li>
            </ol>
        </nav>
        <div class="cardBox myCourses">
            {{--  <div class="d-md-flex align-items-center justify-content-between mb-3">
                <h2 class="fs-6 fw-semibold">My Courses</h2>
                <div class="d-flex gap-2 align-items-center coursesFilter">
                    <label>Filter by:</label>
                    <select class="form-select">
                        <option>Board</option>
                    </select>
                    <select class="form-select">
                        <option>Medium</option>
                    </select>
                    <select class="form-select">
                        <option>Class</option>
                    </select>
                    <select class="form-select">
                        <option>Subject</option>
                    </select>
                </div>
            </div>  --}}
            <div class="table-responsive tbleDiv ">
                <table class="table ">
                    <thead>
                        <tr>
                            <th>Book Name</th>
                            <th>Class</th>
                            <th>Access Code</th>
                            <th>Remaining A.C.</th>
                            <th>Total Chapters</th>
                            <th>Content Group</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courseListing as $data)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center myCourseLft">
                                        <figure>
                                            <img src="{{ asset('frontend/images/akshar-gyan.jpg') }}">
                                        </figure>
                                        <div class="coursesName">
                                            <h3>{{ $data->course_name ?? 'N/A' }}</h3>
                                            <p>Book Product code: N/A</p>
                                            <p>Session: N/A</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $classInfo = $data->metadataValues->where('field_name', 'class')->first();
                                    @endphp
                                    {{ $classInfo->classInfo->name ?? 'N/A' }}
                                </td>
                                <td>{{ $totalAccessCodes }}</td>
                                <td>{{ $unUsedAccessCodes }}</td>
                                <td>12</td>
                                <td>Academic</td>
                                <td>
                                    <a href="{{ route('sp.courses.details') }}" class="bg-transparent border-0 p-0">
                                        <img src="{{ asset('frontend/images/icon-eye.svg') }}" alt=""
                                            width="28">
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
