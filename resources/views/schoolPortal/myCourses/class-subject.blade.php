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
                <li class="breadcrumb-item"><a href="{{ route('sp.my.courses') }}">My Course</a></li>
                <li class="breadcrumb-item active" aria-current="page">Class Subjects</li>
            </ol>
        </nav>
        <div class="cardBox">
            <div class="d-md-flex justify-content-between align-items-center mb-3">
                <div class="headingList my-3 mb-4">
                    <figure class="m-0">
                        <img src="{{ asset('frontend/images/subject-list-icon.svg') }}" alt="" width="36">
                    </figure>
                    <div>
                        <h2 class="fs-6 fw-semibold m-0">{{ count($subjects) }} Subject List</h2>
                        <p>Lorem Ipsum Simply dummy text for typesetting industry</p>
                    </div>
                </div>
                <div class="plannerHeader">
                    <a class="btn btn-primary-gradient rounded-1 py-2 mt-2"
                        href="{{ route('sp.access.codes', $classId) }}">Access
                        Code</a>
                </div>
            </div>

            <div class="row px-md-1">
                @foreach ($subjects as $data)
                    <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                        <div class="languageBox h-100">
                            <img src="{{ checkFile($data->image, 'uploads/subject/') }}" alt="" class="cornerImg">
                            <h6>{{ $data->name }}</h6>
                            <span><b>Total Access Code</b>{{ count($accessCodes) }} </span>
                            <span class="text-primary"><b>Total Book Purchased</b>{{ count($accessCodes) }} </span>
                            <a href="{{ route('sp.course.listing', [$data->id, $classId]) }}"
                                class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
