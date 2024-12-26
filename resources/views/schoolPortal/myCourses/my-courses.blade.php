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
        <div class="cardBox">
            <div class="d-md-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-6 fw-semibold mb-3">My Courses</h2>
                <div class="plannerHeader">
                    <span>Filter by:</span>
                    <div class="d-flex gap-md-3 flex-wrap">
                        <select class="form-select">
                            <option selected="">Medium</option>
                        </select>
                        <select class="form-select">
                            <option selected="">Session</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row px-md-1">
                @foreach ($classCourses as $data)
                    <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                        <div class="exploreBox h-100">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <figure class="m-0">
                                    <img src="{{ asset('frontend/images/nursery-class-icon.png') }}"
                                        alt="Nursery Class Icon">
                                </figure>
                                <span>{{ $data->class->name ?? 'N/A' }}</span>
                            </div>
                            <a href="{{ route('sp.class.subject', $data->class_id) }}" class="btn-explore">Explore <lottie-player
                                    src="{{ asset('frontend/images/right-blue.json') }}" loop autoplay
                                    style="width: 20px;height: 20px;"></lottie-player></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection
