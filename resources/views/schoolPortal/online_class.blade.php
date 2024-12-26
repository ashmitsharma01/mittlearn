@extends('schoolPortal.layouts.master')
@section('content')

    <div class="dashboardMain">
        

        <div class="row">
            <div class="col-lg-8 col-md-12 pe-md-1 mb-3 mb-lg-0">
                <div class="cardBox">
                    <h2 class="fs-6 fw-semibold mb-4">Online Classes</h2>
                    <ul class="nav nav-tabs tbs mb-3">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#scheduledTab"
                                type="button">Scheduled Classes</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#upcomingTab"
                                type="button">Upcoming Classes</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pastab" type="button">Past
                                Classes</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="scheduledTab">
                            <ul class="ScheduleList">
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study1.jpg') }}" alt="">
                                            <div class="labelTxts">English</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> <a href="#instructor" data-bs-toggle="modal">+ Add</a></p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study2.jpg') }}" alt="">
                                            <div class="labelTxts">Science</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> <a href="">+ Add</a></p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study3.jpg') }}" alt="">
                                            <div class="labelTxts">Maths</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> Vidhya Sharma</p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study4.jpg') }}" alt="">
                                            <div class="labelTxts">English</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> Nidhi Vyas</p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study5.jpg') }}" alt="">
                                            <div class="labelTxts">Science</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> Jessica Smith</p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="schedulContent">
                                        <figure><img src="{{ asset('frontend/images/classroom-study4.jpg') }}" alt="">
                                            <div class="labelTxts">Maths</div>
                                        </figure>
                                        <p><b>Date & Time</b> 13-10-2024 02:00 PM</p>
                                        <p><b>Instructor</b> Vidhya Sharma</p>
                                        <a class="btn btn-primary-gradient rounded-1 mx-auto d-block"
                                            href="{{route('online.class.details')}}">View Details</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="upcomingTab">
                            <ul class="upcomingList">
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img src="{{ asset('frontend/images/study-one.jpg') }}"
                                                    alt="">
                                                <div class="labelTxts">Maths</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between flex-md-wrap">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 40 Min left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex flex-md-wrap align-items-center gap-4">
                                                    <span><img src="{{ asset('frontend/images/user-icon-gray.svg') }}" alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study4.jpg') }}" alt="">
                                                <div class="labelTxts">Science</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 1 Hours left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex  align-items-center gap-3">
                                                    <span><img src="{{ asset('frontend/images/user-icon.svg') }}" alt="img"> Neha
                                                        Dubey</span>
                                                    <span><img src="{{ asset('frontend/images/calender-icon.svg') }}" alt="img"> 12-05-2024
                                                        12:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img src="{{ asset('frontend/images/study-three.jpg') }}"
                                                    alt="">
                                                <div class="labelTxts">Computer</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 2 Hours left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex  align-items-center gap-3">
                                                    <span><img src="{{ asset('frontend/images/user-icon.svg') }}" alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/calender-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study2.jpg') }}" alt="">
                                                <div class="labelTxts">English</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 40 Min left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex  align-items-center gap-3">
                                                    <span><img src="{{ asset('frontend/images/user-icon.svg') }}" alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/calender-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img src="{{ asset('frontend/images/study-one.jpg') }}"
                                                    alt="">
                                                <div class="labelTxts">Science</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 1 Hours left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex  align-items-center gap-3">
                                                    <span><img src="{{ asset('frontend/images/user-icon.svg') }}" alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/calender-icon.svg') }}" alt="img"> 12-05-2024
                                                        12:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study4.jpg') }}" alt="">
                                                <div class="labelTxts">Maths</div>
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <div class="d-md-flex justify-content-between">
                                                <h3>Lorem Ipsum Simply dummy text</h3>
                                                <div class="timerleft">
                                                    <img src="{{ asset('frontend/images/timer.svg') }}" alt="img"> 40 Min left
                                                </div>
                                            </div>
                                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="d-md-flex justify-content-between">
                                                <div class="d-md-flex  align-items-center gap-3">
                                                    <span><img src="{{ asset('frontend/images/user-icon.svg') }}" alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/calender-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <a href="">
                                                    <lottie-player src="../images/right-arrow.json"
                                                        background="transparent" speed="1"
                                                        style="width: 26px; height: 26px;background: #30C768;border-radius: 100px;"
                                                        loop autoplay></lottie-player>
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="pastab">
                            <ul class="upcomingList pastUl">
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study3.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <h3>Lorem Ipsum Simply dummy text</h3>
                                            <p class="mb-3">Lorem Ipsum is simply dummy text of the printing and
                                                typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="">
                                                <div class="d-flex">
                                                    <span class="mb-3 w-50"><img src="{{ asset('frontend/images/user-icon-gray.svg') }}"
                                                            alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <div class="learnermain">
                                                    <div class="totalLearner w-50">
                                                        <strong class="">Total Learner</strong>
                                                        <ul class="learnerUl">
                                                            <li><img src="{{ asset('frontend/images/learnerimg1.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg2.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg3.png') }}"></li>
                                                            <li><span>21+</span></li>
                                                        </ul>
                                                    </div>
                                                    <div class="totalLearner">
                                                        <strong>Completion Rate</strong>
                                                        <b>72% </b>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study1.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <h3>Lorem Ipsum Simply dummy text</h3>
                                            <p class="mb-3">Lorem Ipsum is simply dummy text of the printing and
                                                typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="">
                                                <div class="d-flex">
                                                    <span class="mb-3 w-50"><img src="{{ asset('frontend/images/user-icon-gray.svg') }}"
                                                            alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <div class="learnermain">
                                                    <div class="totalLearner w-50">
                                                        <strong class="">Total Learner</strong>
                                                        <ul class="learnerUl">
                                                            <li><img src="{{ asset('frontend/images/learnerimg1.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg2.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg3.png') }}"></li>
                                                            <li><span>21+</span></li>
                                                        </ul>
                                                    </div>
                                                    <div class="totalLearner">
                                                        <strong>Completion Rate</strong>
                                                        <b>72% </b>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study2.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <h3>Lorem Ipsum Simply dummy text</h3>
                                            <p class="mb-3">Lorem Ipsum is simply dummy text of the printing and
                                                typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="">
                                                <div class="d-flex">
                                                    <span class="mb-3 w-50"><img src="{{ asset('frontend/images/user-icon-gray.svg') }}"
                                                            alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <div class="learnermain">
                                                    <div class="totalLearner w-50">
                                                        <strong class="">Total Learner</strong>
                                                        <ul class="learnerUl">
                                                            <li><img src="{{ asset('frontend/images/learnerimg1.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg2.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg3.png') }}"></li>
                                                            <li><span>21+</span></li>
                                                        </ul>
                                                    </div>
                                                    <div class="totalLearner">
                                                        <strong>Completion Rate</strong>
                                                        <b>72% </b>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="upcomingContent">
                                        <div class="upcomingImg">
                                            <figure class="position-relative m-0"><img
                                                    src="../images/classroom-study4.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="upcomingtxt">
                                            <h3>Lorem Ipsum Simply dummy text</h3>
                                            <p class="mb-3">Lorem Ipsum is simply dummy text of the printing and
                                                typesetting
                                                industry. Lorem Ipsum has been the industry's standard dummy text ever
                                                since the 1500s,</p>
                                            <div class="">
                                                <div class="d-flex">
                                                    <span class="mb-3 w-50"><img src="{{ asset('frontend/images/user-icon-gray.svg') }}"
                                                            alt="img"> Vidhi
                                                        Gupta</span>
                                                    <span><img src="{{ asset('frontend/images/time-date-icon.svg') }}" alt="img"> 20-03-2024
                                                        02:00 PM</span>
                                                </div>
                                                <div class="learnermain">
                                                    <div class="totalLearner w-50">
                                                        <strong class="">Total Learner</strong>
                                                        <ul class="learnerUl">
                                                            <li><img src="{{ asset('frontend/images/learnerimg1.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg2.png') }}"></li>
                                                            <li><img src="{{ asset('frontend/images/learnerimg3.png') }}"></li>
                                                            <li><span>21+</span></li>
                                                        </ul>
                                                    </div>
                                                    <div class="totalLearner">
                                                        <strong>Completion Rate</strong>
                                                        <b>72% </b>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="cardBox goingBoxmain">
                    <h2 class="fs-6 fw-semibold mb-4">Ongoing Classes</h2>
                    <div class="mainboxClasses">
                        <div class="ongoingBx">
                            <div class="ongoingimg">
                                <figure class="m-0">
                                    <img src="{{ asset('frontend/images/classroom-study1.jpg') }}" alt="">
                                </figure>
                                <a href=""><lottie-player src="../images/Play-button.json" loop autoplay
                                        style="width: 110px;height: 110px;"></lottie-player></a>
                                <span class="cornerTxt"><img src="{{ asset('frontend/images/user-imgcorner.svg') }}" alt="" width="16"
                                        class="me-1">21</span>
                            </div>
                            <div class="ongoingTxt">
                                <h3>Lorem Ipsum Simply Dummy Text</h3>
                                <div class="profileClasses mb-3">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/learnerimg1.png') }}" alt="">
                                    </figure>
                                    <strong>Neha Dubey</strong>
                                </div>
                                <div class="progress" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: 25%"></div>
                                </div>
                                <div class="mt-3">
                                    <span class="d-block">Subject: Social Studies</span>
                                    <span>Started at: 12:00 PM</span>
                                </div>
                            </div>
                        </div>
                        <div class="ongoingBx">
                            <div class="ongoingimg">
                                <figure class="m-0">
                                    <img src="{{ asset('frontend/images/classroom-study3.jpg') }}" alt="">
                                </figure>
                                <a href=""><lottie-player src="../images/Play-button.json" loop autoplay
                                        style="width: 110px;height: 110px;"></lottie-player></a>
                                <span class="cornerTxt"><img src="{{ asset('frontend/images/user-imgcorner.svg') }}" alt="" width="16"
                                        class="me-1">21</span>
                            </div>
                            <div class="ongoingTxt">
                                <h3>Lorem Ipsum Simply Dummy Text</h3>
                                <div class="profileClasses mb-3">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/learnerimg1.png') }}" alt="">
                                    </figure>
                                    <strong>Neha Dubey</strong>
                                </div>
                                <div class="progress" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: 25%"></div>
                                </div>
                                <div class="mt-3">
                                    <span class="d-block">Subject: Social Studies</span>
                                    <span>Started at: 12:00 PM</span>
                                </div>
                            </div>
                        </div>
                        <div class="ongoingBx">
                            <div class="ongoingimg">
                                <figure class="m-0">
                                    <img src="{{ asset('frontend/images/classroom-study4.jpg') }}" alt="">
                                </figure>
                                <a href=""><lottie-player src="../images/Play-button.json" loop autoplay
                                        style="width: 110px;height: 110px;"></lottie-player></a>
                                <span class="cornerTxt"><img src="{{ asset('frontend/images/user-imgcorner.svg') }}" alt="" width="16"
                                        class="me-1">21</span>
                            </div>
                            <div class="ongoingTxt">
                                <h3>Lorem Ipsum Simply Dummy Text</h3>
                                <div class="profileClasses mb-3">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/learnerimg1.png') }}" alt="">
                                    </figure>
                                    <strong>Neha Dubey</strong>
                                </div>
                                <div class="progress" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: 25%"></div>
                                </div>
                                <div class="mt-3">
                                    <span class="d-block">Subject: Social Studies</span>
                                    <span>Started at: 12:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="offcanvas offcanvas-end " id="addPlanner">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">Add Planner</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Board <b>*</b></label>
                            <select class="form-select">
                                <option>RBSE</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Medium <b>*</b></label>
                            <select class="form-select">
                                <option>Hindi</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Series <b>*</b></label>
                            <select class="form-select">
                                <option selected>1</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Class <b>*</b></label>
                            <select class="form-select">
                                <option selected>Nursery</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group  mb-3">
                            <label>Chapter Title <b>*</b></label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group  mb-3">
                            <label>Allotted Days <b>*</b></label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group bginput mb-3">
                            <label>Start Date <b>*</b></label>
                            <input type="text" class="form-control dateBirth" placeholder="Select Date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Completion Date <b>*</b></label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Total Periods <b>*</b></label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Prior Knowledge</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Teaching Aids<b>*</b></label>
                            <textarea class="form-control" placeholder="Enter here" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Learning Objectives</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Teaching Methodology</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Topics Covered</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Concept Learned</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Exercises</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Classwork</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Homework</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Notes</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Topic Related Activities</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Screening/Review Time</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Student to Bring</label>
                            <select class="form-select">
                                <option>Select Series</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Any other info/Remark</label>
                            <input type="text" class="form-control" placeholder="Enter here">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label>Assign Digital Contents<b>*</b></label>
                            <div
                                class="position-relative fileLabelTxt form-control d-flex align-items-center justify-content-between pe-1">
                                <span id="fileName" class=" d-block pe-3 ">Enter here</span>
                                <label for="fileInput" class="pb-0"><img src="{{ asset('frontend/images/uploadBtn.svg') }}"
                                        width="30"></label>
                                <input type="file" class="form-control d-none" id="fileInput">
                            </div>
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
    <div class="offcanvas offcanvas-end viewAccess " id="viewAccess">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">View Access Code Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <div class="accessDetail mb-3">
                <div class="d-flex justify-content-between mb-2 gap-2">
                    <div class="w-50">
                        <span class="text-success">Total Access Code</span>
                        <b>50</b>
                    </div>
                    <div class="w-50">
                        <span class="text-primary">Occupied Access Code</span>
                        <b>55</b>
                    </div>

                </div>
                <div class="progress-stacked bg-transparent mb-2">
                    <div class="progress" role="progressbar" aria-label="Segment two" aria-valuenow="30"
                        aria-valuemin="0" aria-valuemax="100" style="width: 80%">
                        <div class="progress-bar bg-success"></div>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Segment three" aria-valuenow="20"
                        aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                        <div class="progress-bar bg-primary"></div>
                    </div>
                </div>
                <p>Remaining Code ~ 5</p>
            </div>
            <div class="table-responsive tbleDiv ">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Student List</th>
                            <th colspan="2">
                                <div class="d-flex align-items-center gap-3 justify-content-end">
                                    <span>Assigned</span>
                                    <div class="toggleBtn">
                                        <input type="checkbox" id="switch" /><label for="switch">Toggle</label>
                                    </div>
                                    <span>Not Assigned</span>
                                </div>
                            </th>
                        </tr>
                        <tr>
                            <th>Student Name</th>
                            <th>Access Code</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><a href=""><u>Manish Prajapat</u></a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Vidhi Yadav</u></a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Richi Jain</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Nishta Sharma</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Manish Prajapat</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Rishika Pareek</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Dhwani Sharma</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>
                                <div class="notassignStatus">Assign</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Rishika Pareek</a></td>
                            <td>1234</td>
                            <td>
                                <div class="notassignStatus">Assign</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="offcanvas-footer">
            <div class="d-flex align-items-center justify-content-end gap-4">
                <button type="button" class="btn backbtn">Back</button>
                <button type="button" class="btn btn-primary-gradient rounded-1">Submit</button>
            </div>
        </div>
    </div>
    <div class="modal fade" id="instructor">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header align-items-start border-0">
                    <div class="">
                        <h1 class="modal-title fs-5" id="exampleModalToggleLabel">Select Instructor Name</h1>
                        <p class="m-0">Select Teacher's names to assign classes</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="formPanel">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="form-group mb-3">
                                    <label>Instructor Name</label>
                                    <select class="form-select">
                                        <option selected>Select</option>
                                      </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-end flex-column">
                        <button type="button" class="btn btn-primary-gradient rounded-1 mb-2" data-bs-target="#createFile" data-bs-toggle="modal">Submit</button>
                        <button type="button" class="btn backbtn fw-regular my-2">Back</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/variable-pie.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>
    <script>
        $(function () {
            $("#datepicker").datepicker();
            $("#datepicker1").datepicker();
        });

        $('.toggleBtn').click(function () {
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



// .............

        const fileInput = document.getElementById('fileInput');
        const fileNameSpan = document.getElementById('fileName');

        fileInput.addEventListener('change', function () {
            // If a file is selected, display the file name
            if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
            } else {
                fileNameSpan.textContent = 'Enter here'; // Default text if no file is selected
            }
        });

    </script>

@endsection

