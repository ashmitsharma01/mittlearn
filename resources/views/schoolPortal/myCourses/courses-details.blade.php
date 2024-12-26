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
                <li class="breadcrumb-item"><a href="../admin/my-courses.html">My Courses</a></li>
                <li class="breadcrumb-item"><a href="../admin/my-courses.html">Class Subjects</a></li>
                <li class="breadcrumb-item"><a href="../admin/my-courses.html">Course Listing</a></li>
                <li class="breadcrumb-item active" aria-current="page">Course Details</li>
            </ol>
        </nav>

        <div class="cardBox">
            <div class="chapterBox">
                <div class="d-flex align-items-center gap-3 chapterName mb-4">
                    <div class="chapterNumber">
                        1
                    </div>
                    <div>
                        <h3 class="fs-6 fw-semibold mb-0">Chapter 1 Name</h3>
                        <span>Chapter Day: <b>03</b></span>
                    </div>
                </div>

                <div class="chapterVideos">
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Video<b>(5)</b></h4>
                        <ul class="chapterList">
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image1.jpg') }}" alt="">
                                        <button type="button" class="plybtn" data-bs-toggle="modal"
                                            data-bs-target="#coursePreview"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image2.jpg') }}" alt="">
                                        <button type="button" class="plybtn" data-bs-toggle="modal"
                                            data-bs-target="#coursePreview"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image3.jpg') }}" alt="">
                                        <button type="button" class="plybtn" data-bs-toggle="modal"
                                            data-bs-target="#coursePreview"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image4.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image5.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Document<b>(4)</b></h4>
                        <ul class="chapterList documentList">
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="chapterBox">
                <div class="d-flex align-items-center gap-3 chapterName mb-4">
                    <div class="chapterNumber">
                        2
                    </div>
                    <div>
                        <h3 class="fs-6 fw-semibold mb-0">Chapter 2 Name</h3>
                        <span>Chapter Day: <b>03</b></span>
                    </div>
                </div>

                <div class="chapterVideos">
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Video<b>(5)</b></h4>
                        <ul class="chapterList">
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image1.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image2.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image3.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image4.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image5.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Document<b>(4)</b></h4>
                        <ul class="chapterList documentList">
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="chapterBox">
                <div class="d-flex align-items-center gap-3 chapterName mb-4">
                    <div class="chapterNumber">
                        3
                    </div>
                    <div>
                        <h3 class="fs-6 fw-semibold mb-0">Chapter 3 Name</h3>
                        <span>Chapter Day: <b>03</b></span>
                    </div>
                </div>

                <div class="chapterVideos">
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Video<b>(5)</b></h4>
                        <ul class="chapterList">
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image1.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image2.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image3.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image4.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image5.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Document<b>(4)</b></h4>
                        <ul class="chapterList documentList">
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="chapterBox">
                <div class="d-flex align-items-center gap-3 chapterName mb-4">
                    <div class="chapterNumber">
                        4
                    </div>
                    <div>
                        <h3 class="fs-6 fw-semibold mb-0">Chapter 4 Name</h3>
                        <span>Chapter Day: <b>03</b></span>
                    </div>
                </div>

                <div class="chapterVideos">
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Video<b>(5)</b></h4>
                        <ul class="chapterList">
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image1.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image2.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image3.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image4.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image5.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Document<b>(4)</b></h4>
                        <ul class="chapterList documentList">
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="chapterBox">
                <div class="d-flex align-items-center gap-3 chapterName mb-4">
                    <div class="chapterNumber">
                        5
                    </div>
                    <div>
                        <h3 class="fs-6 fw-semibold mb-0">Chapter 5 Name</h3>
                        <span>Chapter Day: <b>03</b></span>
                    </div>
                </div>

                <div class="chapterVideos">
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Video<b>(5)</b></h4>
                        <ul class="chapterList">
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image1.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image2.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image3.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image4.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure class="position-relative">
                                        <img src="{{ asset('frontend/images/chapter-image5.jpg') }}" alt="">
                                        <button type="button" class="plybtn"><img
                                                src="{{ asset('frontend/images/play-btn.svg') }}" alt=""
                                                width="30"></button>
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                    <div class="mb-4">
                        <h4 class="fs-6 fw-semibold">Document<b>(4)</b></h4>
                        <ul class="chapterList documentList">
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="chapterBtn">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <div class="w-100 p-2">
                                        <p>Lorem Ipsum Dummy Text</p>
                                        <div class="d-flex align-items-center gap-4">
                                            <span><img src="{{ asset('frontend/images/clock.svg') }}" alt=""
                                                    width="12"> 34:45</span>
                                            <span>4.6 <img src="{{ asset('frontend/images/star3.svg') }}" alt=""
                                                    width="18"></span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal coursePrv" id="coursePreview">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0 border-0">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-5 fw-normal">Course Preview</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <p class="py-2 px-3 fs-8">Ceramic How to use Ceramic Cone, Designs on Paper by Ceramic cone.</p>
                    <video width="100%" height="240" controls="">
                        <source src="{{ asset('frontend/images/modal-vid.mp4') }}" type="video/mp4" width="100%">
                    </video>
                </div>
            </div>
        </div>
    </div>
@endsection
