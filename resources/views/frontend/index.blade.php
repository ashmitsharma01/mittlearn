@extends('frontend.layouts.master')

@section('content')
    <div>
        <section class="frontend-main-section">
            <div class="mainBanner homeBanner">
                <div class="container">
                    <div class="bannerSlide">
                        @if (isset($firstBannerAdditional))
                            @foreach ($firstBannerAdditional as $data)
                                <div>
                                    <div class="d-flex flex-wrap">
                                        <div class="bannerTxt">
                                            <h1>{{ $firstBanner->heading ?? '' }}
                                                <b> {{ $data->categoriesFront->name ?? '' }}
                                                </b>
                                            </h1>
                                        </div>
                                        @if (isset($data->image))
                                            <div class="bannerImages">
                                                <img src="{{ Storage::url('uploads/website-pages/academic/' . $data->image) }}"
                                                    alt="mittlearn-image">
                                            </div>
                                        @else
                                            <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>
            </div>

            <div class="pageTab nav nav-tabs" id="myTab" role="tablist">
                <button type="button" class="tabLink nav-link active rounded-0" id="academic-tab" data-bs-toggle="tab"
                    data-bs-target="#academic-tab-pane" role="tab" aria-controls="academic-tab-pane"
                    aria-selected="true">Academic Digital Content</button>
                <button type="button" class="tabLink nav-link rounded-0" id="nonacademic-tab" data-bs-toggle="tab"
                    data-bs-target="#nonacademic-tab-pane" role="tab" aria-controls="nonacademic-tab-pane"
                    aria-selected="false">Talent / Skill</button>
            </div>


            <div class="tab-content">
                <div class="tab-pane fade show active academic-page" id="academic-tab-pane" role="tabpanel"
                    aria-labelledby="academic-tab">
                    <div class="academic-page">
                        <div class="learnSection py-5 mt-0">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Different ways to learn on the platform</h2>
                                    <p>Learn as per your own suitability for online recorded lectures, trainer led online
                                        sessions,
                                        group
                                        sessions and one-on-one sessions</p>
                                </div>
                                <div class="sliderMain">
                                    <div class="slider slider-content">
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img src="{{ asset('frontend/images/sliderImg1.jpg') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Standalone Lecture
                                                </h3>
                                                <p>Learn at your own pace with self explanatory video courses</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img src="{{ asset('frontend/images/sliderImg2.jpg') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Recorded Lectures with Mentoring
                                                </h3>
                                                <p>Learn with self explanatory videos and assisted mentorship</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img src="{{ asset('frontend/images/sliderImg3.jpg') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Group session
                                                </h3>
                                                <p>Group based sessions to assist learning</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img src="{{ asset('frontend/images/sliderImg4.jpg') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    One on one live session
                                                </h3>
                                                <p>one-one based session for a personalized training experience</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="slider slider-thumb">
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/sliderImg1.jpg') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/sliderImg2.jpg') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/sliderImg3.jpg') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <!-- <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <figure><img src="{{ asset('frontend/images/sliderImg4.jpg') }}" alt="mittlearn-image"></figure>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="skillsSection">
                            <div class="skillsDots">
                                <img src="{{ asset('frontend/images/dotsImg.svg') }}" alt="mittlearn-image" width="260">
                            </div>
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Start learning new skills</h2>
                                    <p>Below are some of the quick categories to <br>get started</p>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-md-3">
                                        <a href="" class="skillsBox skillsBox1">
                                            <figure>
                                                <lottie-player
                                                    src="{{ asset('frontend/images/girl-building-sand-castle.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Pre School</h3>
                                            <p>Nursery, K1 - K2</p>
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <a href="" class="skillsBox skillsBox2">
                                            <figure>
                                                <lottie-player
                                                    src="{{ asset('frontend/images/girl-solving-a-puzzle.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Primary School</h3>
                                            <p>Grade 01 - 05</p>
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <a href="" class="skillsBox skillsBox3">
                                            <figure>
                                                <lottie-player
                                                    src="{{ asset('frontend/images/boy-reading-a-book.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Middle School</h3>
                                            <p>Grade 06 - 08</p>
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <a href="" class="skillsBox skillsBox4">
                                            <figure>
                                                <lottie-player
                                                    src="{{ asset('frontend/images/girl-doing-homework.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Senior School</h3>
                                            <p>Grade 09 - 12</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .featureContent .featureTxtbox {
                                width: 100% !important;
                            }
                        </style>
                        <div class="featuresSection">
                            <div class="container">
                                <div class="section-heading">
                                    <h2 class="text-white"><span class="greenBorder"></span>
                                        {{ $coreFeatureBanner->core_title }}</h2>
                                    <p class="text-white">{{ $coreFeatureBanner->core_heading }}</p>
                                </div>
                                <div class="CircleLottie">
                                    <lottie-player src="{{ asset('frontend/images/Loader-animation.json') }}"
                                        background="transparent" speed="1"
                                        style="width: 250px; height: 250px;margin: auto;opacity: .2;" loop
                                        autoplay></lottie-player>
                                </div>
                                <div class="shapeLottie">
                                    <lottie-player src="{{ asset('frontend/images/data.json') }}"
                                        background="transparent" speed="1"
                                        style="width: 550px; height: 550px;margin: auto;" loop autoplay></lottie-player>
                                </div>
                                <div class="featureGroup">
                                    <div class="row">
                                        <div class="col-md-7 pe-md-0 mb-4 mb-md-0">
                                            <div class="featureContent featuresecContent slick-carousel">
                                                @if (isset($coreFeatureBannerAdditional))
                                                    @foreach ($coreFeatureBannerAdditional->chunk(3) as $chunk)
                                                        <div class="d-flex gap-2 mb-2">
                                                            @foreach ($chunk as $data)
                                                                <div class="featureTxtbox">
                                                                    <h3 class="d-flex align-items-center gap-2 mb-3">
                                                                        @if (isset($data->image))
                                                                            <img src="{{ Storage::url('uploads/website-pages/core_icon_image/' . $data->image) }}"
                                                                                alt="Icon Image">
                                                                        @else
                                                                            <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                                alt="Default Image">
                                                                        @endif
                                                                        {{ $data->title ?? '' }}
                                                                    </h3>
                                                                    <p>{{ $data->description ?? '' }}</p>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="featureImg">
                                                <div class="row px-1">
                                                    <div class="col-4 px-2">
                                                        <figure class="portraitImg mb-0">
                                                            <img src="{{ asset('frontend/images/feature-img1.jpg') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                    <div class="col-4 px-2">
                                                        <figure class="landscapeImg">
                                                            <img src="{{ asset('frontend/images/feature-img2.jpg') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                        <figure class="landscapeImg mb-0">
                                                            <img src="{{ asset('frontend/images/feature-img3.jpg') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                    <div class="col-4 px-2">
                                                        <figure class="portraitImg mb-0">
                                                            <img src="{{ asset('frontend/images/feature-img4.jpg') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="courseSection">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        High-Demand Courses: Empower Your Learning with Top-Selling Programs</h2>
                                    <p>Explore all of our courses and pick your suitable ones to enroll and start
                                        earning
                                        with
                                        us!</p>

                                    <a href="{{ route('courses.listing', ['category_slug' => $academicCategory->slug]) }}"
                                        class="btn btn-primary-gradient mt-3 fs-6">View All Courses</a>
                                </div>
                                <div class="mainCourseTab">
                                    <ul class="nav nav-tabs coursesTabs p-0">
                                        <li class="nav-item">
                                            <a class="nav-link active" href="#preSchool" data-bs-toggle="tab">
                                                <i> <img src="{{ asset('frontend/images/pre-school.svg') }}"> <img
                                                        class="hoverImg"
                                                        src="{{ asset('frontend/images/pre-school-white.svg') }}">
                                                </i> Pre - school</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#primarySchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/primary-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/primary-school-white.svg') }}">
                                                </i> Primary School</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#middleSchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/middle-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/middle-school-white.svg') }}">
                                                </i> Middle School</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#seniorSchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/senior-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/senior-school-white.svg') }}">
                                                </i> Senior School</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#preSchool" data-bs-toggle="tab">
                                                <i> <img src="{{ asset('frontend/images/pre-school.svg') }}"> <img
                                                        class="hoverImg"
                                                        src="{{ asset('frontend/images/pre-school-white.svg') }}">
                                                </i> Pre - school</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#primarySchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/primary-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/primary-school-white.svg') }}">
                                                </i> Primary School</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#middleSchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/middle-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/middle-school-white.svg') }}">
                                                </i> Middle School</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#seniorSchool" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('frontend/images/senior-school.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/senior-school-white.svg') }}">
                                                </i> Senior School</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="preSchool">
                                        <div class="row px-md-1">
                                            @if (isset($acadCourses))
                                                @foreach ($acadCourses as $course)
                                                    <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                                                        <div class="coursesBox">
                                                            <figure>
                                                                @php
                                                                    $bookCoverImage = $course->metadataValues->firstWhere(
                                                                        'field_name',
                                                                        'book_cover_image',
                                                                    );
                                                                @endphp

                                                                @if ($bookCoverImage != null)
                                                                    <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                                                        alt="Book Cover Image">
                                                                @else
                                                                    <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                        alt="Default Image">
                                                                @endif
                                                            </figure>
                                                            <div class="d-flex gap-2 justify-content-between px-2">
                                                                <b>Mittlearn</b>
                                                                <div class="d-flex gap-3">
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/heart-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/bookmark-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/cart-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                </div>
                                                            </div>
                                                            <h3 class="px-2">
                                                                {{ limit_words($course->course_name ?? 'No Course Name', 3) }}
                                                            </h3>
                                                            <div class="d-flex flex-wrap gap-3 courseInfo px-2">
                                                                @if (isset($course->metadataValues))
                                                                    @foreach ($course->metadataValues as $metadataValue)
                                                                        @if ($metadataValue->field_name == 'subject')
                                                                            <!-- Print the subject's name using the subjectInfo relationship -->
                                                                            @if ($metadataValue->subjectInfo)
                                                                                <span><img
                                                                                        src="{{ asset('frontend/images/student-icon.svg') }}"
                                                                                        alt="mittlearn-image"
                                                                                        width="14">
                                                                                    Sub:
                                                                                    {{ $metadataValue->subjectInfo->name ?? '' }}
                                                                                </span>
                                                                            @endif
                                                                        @endif

                                                                        @if ($metadataValue->field_name == 'class' && $metadataValue->classInfo)
                                                                            <span><img
                                                                                    src="{{ asset('frontend/images/student-icon.svg') }}"
                                                                                    alt="mittlearn-image" width="14">
                                                                                Class:
                                                                                {{ $metadataValue->classInfo->name ?? '' }}
                                                                            </span>
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                                {{-- <span><img src="{{ asset('frontend/images/lessons-icon.svg') }}" alt="mittlearn-image" width="14"> 08 Lessons</span> --}}
                                                            </div>
                                                            <hr>
                                                            <div
                                                                class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                                                <div class="pricetag">
                                                                    <span>₹
                                                                        {{ number_format($course->price) ?? '' }}</span>
                                                                    @php
                                                                        if ($course->discount_type == 'flat') {
                                                                            $finalPrice =
                                                                                $course->price -
                                                                                $course->discount_value;
                                                                        } elseif (
                                                                            $course->discount_type == 'percentage'
                                                                        ) {
                                                                            $finalPrice =
                                                                                $course->price -
                                                                                ($course->discount_value / 100) *
                                                                                    $course->price;
                                                                        } else {
                                                                            $finalPrice = $course->price;
                                                                        }
                                                                    @endphp
                                                                    ₹ {{ number_format($finalPrice) ?? '' }}
                                                                </div>
                                                                <a href="{{ route('about-acadcourse', $course->slug) }}"
                                                                    class="btn btn-primary-gradient rounded-1">Know
                                                                    more</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>


                                    <div class="tab-pane fade" id="primarySchool">...</div>
                                    <div class="tab-pane fade" id="middleSchool">...</div>
                                    <div class="tab-pane fade" id="seniorSchool">...</div>
                                </div>

                            </div>
                        </div>
                        <div class="launchedSection py-5">
                            <div class="exclusiveTag">
                                <lottie-player src="{{ asset('frontend/images/exclusive-tag-red.json') }}"
                                    background="transparent" speed="1"
                                    style="width: 130px; height: 130px;margin: auto;" loop autoplay></lottie-player>
                            </div>
                            <div class="container">
                                <div class="section-heading pb-0">
                                    <h2 class=""><span class="greenBorder"></span>
                                        Newly Launched</h2>
                                </div>
                                <ul class="nav nav-tabs coursesTabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#preSchool1" data-bs-toggle="tab">Pre -
                                            school</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#primarySchool2" data-bs-toggle="tab">Primary
                                            School</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#middleSchool3" data-bs-toggle="tab">Middle
                                            School</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#seniorSchool4" data-bs-toggle="tab">Senior
                                            School</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="preSchool1">
                                        <div class="exploreMain">
                                            <div class="slider slider-explore">
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry
                                                        </h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry.
                                                            Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when
                                                            an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type
                                                            specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img src="{{ asset('frontend/images/exploreImg.png') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                </div>
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry
                                                        </h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry.
                                                            Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when
                                                            an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type
                                                            specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/middle-schoolImg.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                    </div>
                                                </div>
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry
                                                        </h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry.
                                                            Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when
                                                            an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type
                                                            specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/senior-schoolImg.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="slider slider-explore-thumb">
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/primary-schoolImg.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Primary School <b>Grade: 01 - 05</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/middle-schoolImg.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Middle School <b>Grade: 06 - 08</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/senior-schoolImg.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Senior School <b>Grade: 09 - 12</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="primarySchool2">...</div>
                                    <div class="tab-pane fade" id="middleSchool3">...</div>
                                    <div class="tab-pane fade" id="seniorSchool4">...</div>
                                </div>
                            </div>
                        </div>
                        @include('frontend.plans')
                        <div class="meetSection py-5">
                            <div class="meetLottie">
                                <lottie-player src="{{ asset('frontend/images/double-lines.json') }}"
                                    background="transparent" speed="1"
                                    style="width: 250px; height: 250px;margin: auto;opacity: .7;" loop
                                    autoplay></lottie-player>
                            </div>
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        {{ $instructorBanner->instructor_title ?? '' }}</h2>
                                    <p> Meet our associated trainer and what <br> drives them to keep moving </p>
                                </div>

                                <div class="meetMain">
                                    <div class="slider meetSlider">
                                        @foreach ($instructorList as $data)
                                            <div>
                                                <div class="meetSliderContent">
                                                    <div class="meetslidertxt">
                                                        <div class="d-md-flex flex-wrap gap-3">
                                                            <div>
                                                                <span>{{ $data->user->name ?? '' }}</span>
                                                                <b>{{ $data->user->userAdditionalDetail->designation ?? '' }}</b>
                                                            </div>
                                                        </div>
                                                        <p>{{ $data->user->userAdditionalDetail->about ?? '' }}</p>

                                                        <div class="d-flex align-items-center gap-3">
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->facebook ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/facebook-blue.svg') }}"
                                                                    alt="Facebook"></a>
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->linkedin ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/linkedin-blue.svg') }}"
                                                                    alt="LinkedIn"></a>
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->twitter ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/twitter-blue.svg') }}"
                                                                    alt="Twitter"></a>
                                                        </div>
                                                    </div>
                                                    <div class="meetprofileImg">
                                                        <figure>
                                                            @if (!empty($data->user->userAdditionalDetail->image))
                                                                <img src="{{ Storage::url('uploads/user/instructor/' . $data->user->userAdditionalDetail->image) }}"
                                                                    alt="Instructor Image">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                    alt="Default Image">
                                                            @endif
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="slider meetSliderThumb">
                                        @foreach ($instructorList as $data)
                                            <div>
                                                <div class="meetContent">
                                                    <figure>
                                                        <img src="{{ !empty($data->user->userAdditionalDetail->image) ? Storage::url('uploads/user/instructor/' . $data->user->userAdditionalDetail->image) : asset('frontend/images/default-image.jpg') }}"
                                                            alt="Instructor Image">
                                                    </figure>
                                                    <span>{{ $data->user->name ?? '' }}</span>
                                                    <b>{{ $data->user->userAdditionalDetail->designation ?? '' }}</b>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="studentSayAbout">
                            <div class="container">
                                <div class="section-heading">
                                    <h2 class="text-white"><span class="greenBorder"></span>
                                        {{ $testimonialBanner->heading_1 ?? '' }}</h2>
                                    <p class="text-white">{{ $testimonialBanner->sub_heading_1 ?? '' }}</p>
                                </div>
                                <div class="aboutSliderSec position-relative">
                                    <div class="topImg">
                                        <lottie-player src="{{ asset('frontend/images/customer-response.json') }}"
                                            background="transparent" speed="1" style="width: 250px; height: 250px;"
                                            loop autoplay></lottie-player>
                                    </div>
                                    <div class="sayAboutSlider">
                                        @if (isset($testimonial))
                                            @foreach ($testimonial as $data)
                                                <div class="item">
                                                    <div class="sayAbout">
                                                        <p>{{ $data->comment }}</p>
                                                        <div class="sayProfile">
                                                            <figure>
                                                                @if (isset($data->image))
                                                                    <img src="{{ Storage::url('uploads/testimonial-profile/' . $data->image) }}"
                                                                        alt="Profile Image">
                                                                @else
                                                                    <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                        alt="Default Image">
                                                                @endif
                                                            </figure>
                                                            <strong><b>{{ $data->name ?? '' }}</b>
                                                                {{ $data->designation ?? '' }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="advantagesSection">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Our Association brings Advantages to Schools, Students, Parents, and
                                        Individuals
                                    </h2>
                                </div>

                                <div class="row flex-row-reverse">
                                    <div class="col-md-6 position-relative mb-4 mb-md-0">
                                        <ul class="nav nav-tabs benefitsTab">
                                            <li class="nav-item">
                                                <button class="nav-link active" data-bs-toggle="tab"
                                                    data-bs-target="#schoolTab" type="button">
                                                    <figure>
                                                        <img src="{{ asset('frontend/images/schools-icon.svg') }}"
                                                            alt="mittlearn-image" width="25" height="25">
                                                    </figure>
                                                    Schools
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab"
                                                    data-bs-target="#studentTab" type="button">
                                                    <figure>
                                                        <img src="{{ asset('frontend/images/student-icon1.svg') }}"
                                                            alt="mittlearn-image" width="25" height="25">
                                                    </figure>Students
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#parentTab"
                                                    type="button">
                                                    <figure>
                                                        <img src="{{ asset('frontend/images/parents-icon.svg') }}"
                                                            alt="mittlearn-image" width="40" height="25">
                                                    </figure>Parents
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab"
                                                    data-bs-target="#individualsTab" type="button">
                                                    <figure>
                                                        <img src="{{ asset('frontend/images/individuals-icon.svg') }}"
                                                            alt="mittlearn-image" width="25" height="25">
                                                    </figure>Individuals
                                                </button>
                                            </li>
                                        </ul>
                                        <div class="arrowImg">
                                            <lottie-player src="{{ asset('frontend/images/arrow.json') }}"
                                                background="transparent" speed="1"
                                                style="width: 90px; height: 90px;" loop autoplay></lottie-player>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="schoolTab">
                                                <div class="benefitContent">
                                                    <h4>Benefits for Schools</h4>
                                                    <ul>
                                                        <li>
                                                            <strong>Expanded Curriculum :</strong>
                                                            <p>Schools can diversify their offerings by
                                                                incorporating
                                                                supplementary
                                                                courses,
                                                                enriching the educational experience and catering to
                                                                a
                                                                broader
                                                                range of
                                                                student interests</p>
                                                        </li>
                                                        <li>
                                                            <strong>Enhanced Reputation:</strong>
                                                            <p>Providing students with opportunities to learn
                                                                additional
                                                                skills
                                                                and earn
                                                                certifications can enhance the school's reputation
                                                                and
                                                                attract a
                                                                more
                                                                diverse student body.</p>
                                                        </li>
                                                        <li>
                                                            <strong>Cost-Efficient Training:</strong>
                                                            <p>Schools can leverage existing talents within their
                                                                faculty or
                                                                tap
                                                                into
                                                                external expertise to provide specialized training
                                                                without
                                                                significant
                                                                additional costs.</p>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="studentTab">
                                                <div class="benefitContent">
                                                    <h4>Benefits for Students</h4>
                                                    <ul>
                                                        <li>
                                                            <strong>Flexible Learning Environment:</strong>
                                                            <p>Students can explore and learn new talents from the
                                                                comfort
                                                                of
                                                                their
                                                                homes,
                                                                adapting their study schedule to their preferences.
                                                            </p>
                                                        </li>
                                                        <li>
                                                            <strong>Skill Enhancement:</strong>
                                                            <p>Existing skills can be taken to the next level,
                                                                allowing
                                                                students
                                                                to
                                                                continually improve and excel in their chosen areas
                                                                of
                                                                interest.
                                                            </p>
                                                        </li>
                                                        <li>
                                                            <strong>Certification and Recognition:</strong>
                                                            <p>Completion of courses with add-on quizzes and
                                                                interactive
                                                                worksheets
                                                                leads to
                                                                valuable certifications, showcasing their expertise
                                                                to
                                                                potential
                                                                employers
                                                                or educational institutions.</p>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="parentTab">
                                                <div class="benefitContent">
                                                    <h4>Benefits for Parents</h4>
                                                    <ul>
                                                        <li>
                                                            <strong>Cost-Effective:</strong>
                                                            <p>Parents can save on commuting, material, and possibly
                                                                tuition
                                                                fees by
                                                                opting
                                                                for online courses, making quality education more
                                                                affordable.
                                                            </p>
                                                        </li>
                                                        <li>
                                                            <strong>Supervised Learning:</strong>
                                                            <p>Parents can monitor their child's progress and
                                                                engagement
                                                                in
                                                                the
                                                                courses,
                                                                ensuring a productive learning experience and
                                                                providing
                                                                support
                                                                as
                                                                needed.
                                                            </p>
                                                        </li>
                                                        <li>
                                                            <strong>Diverse Learning Opportunities:</strong>
                                                            <p>Online courses offer a wider range of subjects and
                                                                skills,
                                                                enabling
                                                                parents
                                                                to help their children explore various interests and
                                                                aptitudes
                                                                beyond
                                                                the
                                                                conventional school curriculum.</p>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="individualsTab">
                                                <div class="benefitContent">
                                                    <h4>Benefits for Individuals</h4>
                                                    <ul>
                                                        <li>
                                                            <strong>Holistic Skill Development:</strong>
                                                            <p>Individuals can broaden their skill set by accessing
                                                                courses
                                                                that
                                                                are not
                                                                part of their formal education, enabling
                                                                well-rounded
                                                                personal
                                                                and
                                                                professional growth.</p>
                                                        </li>
                                                        <li>
                                                            <strong>Tailored Learning:</strong>
                                                            <p>Online courses allow individuals to focus on specific
                                                                areas
                                                                of
                                                                interest
                                                                or
                                                                skills they want to acquire, tailoring their
                                                                learning
                                                                journey to
                                                                match
                                                                their
                                                                unique aspirations.</p>
                                                        </li>
                                                        <li>
                                                            <strong>Career Advancement:</strong>
                                                            <p>Earning certifications from supplementary courses can
                                                                enhance
                                                                an
                                                                individual's
                                                                resume and open doors to new career opportunities
                                                                for
                                                                advancement within
                                                                their current field.</p>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="exclusiveBlog">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Exclusive Blog</h2>
                                    <p>Get to know what's trending</p>
                                </div>
                                <div class="row">
                                    <div class="col-md-7 pe-md-4">
                                        <div class="row">
                                            @if (isset($exclusiveBlogs))
                                                @foreach ($exclusiveBlogs as $index => $data)
                                                    <div class="col-md-6 mb-3 mb-md-0">
                                                        <div class="blogContent">
                                                            <figure class="blogImg">
                                                                <a
                                                                    href="{{ route('blog.details', ['slug' => $data->slug]) }}">
                                                                    @if (isset($data->blogsMedia->attachment_file))
                                                                        <img src="{{ Storage::url('uploads/blog/' . $data->blogsMedia->attachment_file) }}"
                                                                            alt="mittlearn-image">
                                                                    @else
                                                                        <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                            alt="Default Image">
                                                                    @endif
                                                                </a>
                                                            </figure>
                                                            <span>Technology</span>
                                                            <h4><a
                                                                    href="{{ route('blog.details', ['slug' => $data->slug]) }}">{{ $data->title }}</a>
                                                            </h4>
                                                            <p>{!! $data->meta_description ?? '' !!}</p>
                                                            <div class="blogProfile">
                                                                <figure>
                                                                    <img src="{{ asset('frontend/images/blog-profile.jpg') }}"
                                                                        alt="mittlearn-image">
                                                                </figure>
                                                                <strong><b>Mittlearn</b>{{ $data->formatted_date ?? '' }}</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                        </div>
                                    </div>
                                    <div class="col-md-5 border-start ps-md-4">
                                        <ul class="recentBlogList">
                                            @if (isset($exclusiveBlogList))
                                                @foreach ($exclusiveBlogList as $data)
                                                    <li>
                                                        <strong>{{ $data->title ?? '' }}</strong>
                                                        <a href="{{ route('blog.details', ['slug' => $data->slug]) }}">Learn
                                                            More</a>
                                                    </li>
                                                @endforeach
                                            @endif

                                            <div class="text-end">
                                                <a href="{{ route('blogs') }}" class="btn btn-success rounded-1 fs-7">
                                                    View All
                                                </a>
                                            </div>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade nonacademic-page" id="nonacademic-tab-pane" role="tabpanel"
                    aria-labelledby="nonacademic-tab">
                    <div class="nonacademic-page">
                        <div class="learnSection py-5 mt-0">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Different ways to learn on the platform</h2>
                                    <p>Learn as per your own suitability for online recorded lectures, trainer led
                                        online
                                        sessions, group
                                        sessions and one-on-one sessions</p>
                                </div>
                                <div class="sliderMain">
                                    <div class="slider slider-content">
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img
                                                        src="{{ asset('frontend/images/slider-differentImg1.png') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Standalone Lecture
                                                </h3>
                                                <p>Learn at your own pace with self explanatory video courses</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img
                                                        src="{{ asset('frontend/images/slider-differentImg2.png') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Standalone Lecture
                                                </h3>
                                                <p>Learn at your own pace with self explanatory video courses</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img
                                                        src="{{ asset('frontend/images/slider-differentImg3.png') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Standalone Lecture
                                                </h3>
                                                <p>Learn at your own pace with self explanatory video courses</p>
                                            </div>
                                        </div>
                                        <div class="sliderContent">
                                            <div class="sliderImg">
                                                <figure><img
                                                        src="{{ asset('frontend/images/slider-differentImg4.png') }}"
                                                        alt="mittlearn-image">
                                                </figure>
                                            </div>
                                            <div class="sliderImgtxt">
                                                <h3>
                                                    <span class="greenBorder"></span>
                                                    Standalone Lecture
                                                </h3>
                                                <p>Learn at your own pace with self explanatory video courses</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="slider slider-thumb">
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/slider-differentImg1.png') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/slider-differentImg2.png') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <div>
                                            <figure><img src="{{ asset('frontend/images/slider-differentImg3.png') }}"
                                                    alt="mittlearn-image">
                                            </figure>
                                        </div>
                                        <!-- <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <figure><img src="{{ asset('frontend/images/slider-differentImg4.png') }}" alt="mittlearn-image"></figure>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="skillsSection">
                            <div class="skillsDots">
                                <img src="{{ asset('frontend/images/dotsImg.svg') }}" alt="mittlearn-image"
                                    width="260">
                            </div>
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        Start learning new skills</h2>
                                    <p>Below are some of the quick categories <br> to get started</p>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-6 col-md-3 mb-3">
                                        <a href="" class="skillsBox skillsBox1">
                                            <figure>
                                                <lottie-player src="{{ asset('frontend/images/creativity.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Creativity</h3>
                                            <!-- <p>Nursery, K1 - K2</p> -->
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <a href="" class="skillsBox skillsBox2">
                                            <figure>
                                                <lottie-player src="{{ asset('frontend/images/music.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Music</h3>
                                            <!-- <p>Grade 01 - 05</p> -->
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <a href="" class="skillsBox skillsBox3">
                                            <figure>
                                                <lottie-player src="{{ asset('frontend/images/dance.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Dance</h3>
                                            <!-- <p>Grade 06 - 08</p> -->
                                        </a>
                                    </div>
                                    <div class="col-6 col-md-3 mb-3">
                                        <a href="" class="skillsBox skillsBox4">
                                            <figure>
                                                <lottie-player src="{{ asset('frontend/images/language.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 130px; height: 130px;margin: auto;" loop
                                                    autoplay></lottie-player>
                                            </figure>
                                            <h3>Language</h3>
                                        </a>
                                    </div>
                                    <!-- <div class="col-6 col-md-3">                                                                                                                                                                                                                                                                                                                                                                                           </div> -->
                                </div>
                            </div>
                        </div>
                        <div class="languageEducation" id="languageEducationSection">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-6 mb-5 mb-md-0">
                                        <div class="section-heading text-start">
                                            <h2><span class="greenBorder"></span>
                                                Language Education For</h2>
                                        </div>

                                        <div class="educationTxt">
                                            <h3>Learn <b id="dynamicText">German</b> from Professionals</h3>
                                            <p>School student's learning foreign language as an optional subject</p>
                                            <a href="" class="btn-success rounded-2">Show More</a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="circleImg text-center position-relative">
                                            <img src="{{ asset('frontend/images/circleImg.svg') }}" width="370"
                                                class="d-inline-block" id="circleImage">

                                            <div class="locationImge">
                                                <figure><img id="locationImage"
                                                        src="{{ asset('frontend/images/location-img1.jpg') }}">
                                                </figure>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="featuresSection">
                            <div class="container">
                                <div class="section-heading">
                                    <h2 class="text-white"><span class="greenBorder"></span>
                                        {{ $coreFeatureBanner->core_title ?? '' }}</h2>
                                    <p class="text-white">{{ $coreFeatureBanner->core_heading ?? '' }}</p>
                                </div>
                                <div class="CircleLottie">
                                    <lottie-player src="{{ asset('frontend/images/Loader-animation.json') }}"
                                        background="transparent" speed="1"
                                        style="width: 250px; height: 250px;margin: auto;opacity: .2;" loop
                                        autoplay></lottie-player>
                                </div>
                                <div class="shapeLottie">
                                    <lottie-player src="{{ asset('frontend/images/data.json') }}"
                                        background="transparent" speed="1"
                                        style="width: 550px; height: 550px;margin: auto;" loop autoplay></lottie-player>
                                </div>
                                <div class="featureGroup">
                                    <div class="row">
                                        <div class="col-md-7 pe-md-0 mb-4 mb-md-0">
                                            <div class="featureContent featuresecContent slick-carousel">
                                                @if (isset($coreNonFeatureBannerAdditional))
                                                    @foreach ($coreNonFeatureBannerAdditional->chunk(2) as $chunk)
                                                        <div class="d-flex gap-2 mb-2">
                                                            @foreach ($chunk as $data)
                                                                <div class="featureTxtbox">
                                                                    <h3 class="d-flex align-items-center gap-2 mb-3">
                                                                        @if (isset($data->image))
                                                                            <img src="{{ Storage::url('uploads/website-pages/non_academic_core_icon_image/' . $data->image) }}"
                                                                                alt="Icon Image">
                                                                        @else
                                                                            <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                                alt="Default Image">
                                                                        @endif
                                                                        {{ $data->title ?? '' }}
                                                                    </h3>
                                                                    <p>{{ $data->description ?? '' }}</p>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="featureImg">
                                                <div class="row px-1">
                                                    <div class="col-4 px-2">
                                                        <figure class="portraitImg mb-0">
                                                            <img src="{{ asset('frontend/images/slider-differentImg3.png') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                    <div class="col-4 px-2">
                                                        <figure class="landscapeImg">
                                                            <img src="{{ asset('frontend/images/courseSecondimg.png') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                        <figure class="landscapeImg mb-0">
                                                            <img src="{{ asset('frontend/images/courseThreeimg.png') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                    <div class="col-4 px-2">
                                                        <figure class="portraitImg mb-0">
                                                            <img src="{{ asset('frontend/images/slider-differentImg4.png') }}"
                                                                alt="mittlearn-image">
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="courseSection">
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        High-Demand Courses: Empower Your Learning with Top-Selling Programs</h2>
                                    <p>Explore all of our courses and pick your suitable ones to enroll and start
                                        earning
                                        with
                                        us!</p>

                                    <a href="{{ route('courses.listing', ['category_slug' => $nonAcademicCategory->slug]) }}"
                                        class="btn btn-primary-gradient mt-3 fs-6">View All Courses</a>

                                    <!-- <a href="{{ route('courses.listing', ['category_slug' => $academicCategory->slug]) }}" class="btn btn-primary-gradient mt-3 fs-6">View All Courses</a> -->


                                </div>


                                <div class="mainCourseTab">
                                    <ul class="nav nav-tabs coursesTabs pb-0">
                                        <li class="nav-item">
                                            <a class="nav-link active" href="#dance" data-bs-toggle="tab"><i>
                                                    <img src="{{ asset('images/dance.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/dance-white.svg') }}">
                                                </i> Dance</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#music" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/singing.svg') }}"> <img
                                                        class="hoverImg"
                                                        src="{{ asset('frontend/images/singing-white.svg') }}">
                                                </i> Singing Classes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/paint.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/paint-white.svg') }}">
                                                </i> Art & Craft</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/abacus.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/abacus-white.svg') }}">
                                                </i> Abacus Classes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/western.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/western-white.svg') }}">
                                                </i> Western Vocal Classes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/yoga.svg') }}"> <img
                                                        class="hoverImg"
                                                        src="{{ asset('frontend/images/yoga-white.svg') }}">
                                                </i> Yoga</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/self defence.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/self defence-white.svg') }}">
                                                </i> Self Defence</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#creativity" data-bs-toggle="tab"><i> <img
                                                        src="{{ asset('frontend/images/self defence.svg') }}">
                                                    <img class="hoverImg"
                                                        src="{{ asset('frontend/images/self defence-white.svg') }}">
                                                </i> Self Defence</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="dance">
                                        <div class="row px-md-1">
                                            @if (isset($nonAcadCourses))
                                                @foreach ($nonAcadCourses as $noncourse)
                                                    <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                                                        <div class="coursesBox">
                                                            <figure>
                                                                @php
                                                                    $bannerImage = $noncourse->metadataValues->firstWhere(
                                                                        'field_name',
                                                                        'banner_image',
                                                                    );
                                                                @endphp
                                                                @if ($bannerImage)
                                                                    <img src="{{ Storage::url($bannerImage->field_value) }}"
                                                                        alt="Banner Image">
                                                                @else
                                                                    <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                        alt="Default Image">
                                                                @endif
                                                            </figure>

                                                            <div class="d-flex gap-2 justify-content-between px-2">
                                                                <b>Mittlearn</b>
                                                                <div class="d-flex gap-3">
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/heart-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/bookmark-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                    <button type="button"
                                                                        class="bg-transparent border-0 p-0"><img
                                                                            src="{{ asset('frontend/images/cart-icon.svg') }}"
                                                                            alt="mittlearn-image" width="18"></button>
                                                                </div>
                                                            </div>
                                                            <h3 class="px-2">
                                                                {{ limit_words($noncourse->course_name ?? 'No Course Name', 3) }}
                                                            </h3>
                                                            <div class="d-flex flex-wrap gap-3 courseInfo px-2">
                                                                <span><img
                                                                        src="{{ asset('frontend/images/lessons-icon.svg') }}"
                                                                        alt="mittlearn-image" width="14"> 08
                                                                    Lessons</span>
                                                                <span><img
                                                                        src="{{ asset('frontend/images/student-icon.svg') }}"
                                                                        alt="mittlearn-image" width="14"> 71
                                                                    Students</span>
                                                                <span><img
                                                                        src="{{ asset('frontend/images/timer-icon.svg') }}"
                                                                        alt="mittlearn-image" width="14"> 43
                                                                    minutes</span>
                                                            </div>
                                                            <hr>
                                                            <div
                                                                class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                                                <div class="pricetag">
                                                                    <span>₹
                                                                        {{ number_format($noncourse->price) ?? '' }}</span>
                                                                    @php
                                                                        if ($noncourse->discount_type == 'flat') {
                                                                            $finalPrice =
                                                                                $noncourse->price -
                                                                                $noncourse->discount_value;
                                                                        } elseif (
                                                                            $noncourse->discount_type == 'percent'
                                                                        ) {
                                                                            $finalPrice =
                                                                                $noncourse->price -
                                                                                ($noncourse->discount_value / 100) *
                                                                                    $noncourse->price;
                                                                        } else {
                                                                            $finalPrice = $noncourse->price;
                                                                        }
                                                                    @endphp
                                                                    ₹ {{ number_format($finalPrice) ?? '' }}
                                                                </div>
                                                                <a href="{{ route('about-nonacadcourse', $noncourse->slug) }}"
                                                                    class="btn btn-primary-gradient rounded-1">Know
                                                                    more</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="music">...</div>
                                    <div class="tab-pane fade" id="creativity">...</div>

                                </div>
                            </div>
                        </div>
                        <div class="launchedSection py-5">
                            <div class="exclusiveTag">
                                <lottie-player src="{{ asset('frontend/images/exclusive-tag-red.json') }}"
                                    background="transparent" speed="1"
                                    style="width: 130px; height: 130px;margin: auto;" loop autoplay></lottie-player>
                            </div>
                            <div class="container">
                                <div class="section-heading pb-0">
                                    <h2 class=""><span class="greenBorder"></span>
                                        Newly Launched</h2>
                                </div>
                                <ul class="nav nav-tabs coursesTabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#dance1" data-bs-toggle="tab">Dance </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#music2" data-bs-toggle="tab">Music</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#creativity3" data-bs-toggle="tab">Creativity</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="dance1">
                                        <div class="exploreMain">
                                            <div class="slider slider-explore">
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry</h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry. Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg2.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                    </div>
                                                </div>
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry</h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry. Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg3.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                    </div>
                                                </div>
                                                <div class="sliderContent">
                                                    <div class="sliderImgtxt">
                                                        <h3>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry</h3>
                                                        <p>Lorem Ipsum is simply dummy text of the printing and
                                                            typesetting
                                                            industry. Lorem
                                                            Ipsum has been the industry's standard dummy text ever
                                                            since
                                                            the
                                                            1500s, when an
                                                            unknown printer took a galley of type and scrambled it
                                                            to
                                                            make a
                                                            type specimen
                                                            book. It has survived not only five centuries,</p>
                                                        <a href="#"
                                                            class="btn btn-primary btn-primary-gradient rounded-5 px-4">Explore
                                                            <i class="bi bi-arrow-right"></i></a>
                                                    </div>
                                                    <div class="sliderImg">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg4.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="slider slider-explore-thumb">
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg2.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Kathak <b>Mittlearn</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg3.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Folk Dance <b>Mittlearn</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="exploreconTent">
                                                        <figure><img
                                                                src="{{ asset('frontend/images/launchedImg4.png') }}"
                                                                alt="mittlearn-image"></figure>
                                                        <div class="d-none d-md-flex justify-content-between px-2 pb-3">
                                                            <span>Contemporary <b>Mittlearn</b></span>
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/greenArrow.png') }}"
                                                                    alt="mittlearn-image" width="15">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="music2">...</div>
                                    <div class="tab-pane fade" id="creativity3">...</div>
                                </div>
                            </div>
                        </div>
                        @include('frontend.plans')
                        <div class="meetSection py-5">
                            <div class="meetLottie">
                                <lottie-player src="{{ asset('frontend/images/double-lines.json') }}"
                                    background="transparent" speed="1"
                                    style="width: 250px; height: 250px;margin: auto;opacity: .7;" loop
                                    autoplay></lottie-player>
                            </div>
                            <div class="container">
                                <div class="section-heading">
                                    <h2><span class="greenBorder"></span>
                                        {{ $instructorBanner->instructor_title ?? '' }}</h2>
                                    <p>Meet our associated trainer and what <br> drives them to keep moving</p>
                                </div>
                                <div class="meetMain">
                                    <div class="slider meetSlider">
                                        @foreach ($instructorList as $data)
                                            <div>
                                                <div class="meetSliderContent">
                                                    <div class="meetslidertxt">
                                                        <div class="d-md-flex flex-wrap gap-3">
                                                            <div>
                                                                <span>{{ $data->user->name ?? '' }}</span>
                                                                <b>{{ $data->user->userAdditionalDetail->designation ?? '' }}</b>
                                                            </div>
                                                        </div>
                                                        <p>{{ $data->user->userAdditionalDetail->about ?? '' }}</p>

                                                        <div class="d-flex align-items-center gap-3">
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->facebook ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/facebook-blue.svg') }}"
                                                                    alt="Facebook"></a>
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->linkedin ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/linkedin-blue.svg') }}"
                                                                    alt="LinkedIn"></a>
                                                            <a
                                                                href="{{ $data->user->userAdditionalDetail->twitter ?? '#' }}"><img
                                                                    src="{{ asset('frontend/images/twitter-blue.svg') }}"
                                                                    alt="Twitter"></a>
                                                        </div>
                                                    </div>
                                                    <div class="meetprofileImg">
                                                        <figure>
                                                            @if (!empty($data->user->userAdditionalDetail->image))
                                                                <img src="{{ Storage::url('uploads/user/instructor/' . $data->user->userAdditionalDetail->image) }}"
                                                                    alt="Instructor Image">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                    alt="Default Image">
                                                            @endif
                                                        </figure>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="slider meetSliderThumb">
                                        @foreach ($instructorList as $data)
                                            <div>
                                                <div class="meetContent">
                                                    <figure>
                                                        <img src="{{ !empty($data->user->userAdditionalDetail->image) ? Storage::url('uploads/user/instructor/' . $data->user->userAdditionalDetail->image) : asset('frontend/images/default-image.jpg') }}"
                                                            alt="Instructor Image">
                                                    </figure>
                                                    <span>{{ $data->user->name ?? '' }}</span>
                                                    <b>{{ $data->user->userAdditionalDetail->designation ?? '' }}</b>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="studentSayAbout">
                                    <div class="container">
                                        <div class="section-heading">
                                            <h2 class="text-white"><span class="greenBorder"></span>
                                                {{ $testimonialBanner->heading_1 ?? '' }}</h2>
                                            <p class="text-white">{{ $testimonialBanner->sub_heading_1 ?? '' }}</p>
                                        </div>
                                        <div class="aboutSliderSec position-relative">
                                            <div class="topImg">
                                                <lottie-player
                                                    src="{{ asset('frontend/images/customer-response.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 250px; height: 250px;" loop autoplay></lottie-player>
                                            </div>
                                            <div class="sayAboutSlider">
                                                @if (isset($testimonial))
                                                    @foreach ($testimonial as $data)
                                                        <div class="item">
                                                            <div class="sayAbout">
                                                                <p>{{ $data->comment ?? '' }}</p>
                                                                <div class="sayProfile">
                                                                    <figure>
                                                                        @if (isset($data->image))
                                                                            <img src="{{ Storage::url('uploads/testimonial-profile/' . $data->image) }}"
                                                                                alt="Profile Image">
                                                                        @else
                                                                            <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                                alt="Default Image">
                                                                        @endif
                                                                    </figure>
                                                                    <strong><b>{{ $data->name ?? '' }}</b>
                                                                        {{ $data->designation ?? '' }}</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="advantagesSection">
                                    <div class="container">
                                        <div class="section-heading">
                                            <h2><span class="greenBorder"></span>
                                                Our Association brings Advantages to Schools, Students, Parents, and
                                                Individuals
                                            </h2>
                                        </div>

                                        <div class="row flex-row-reverse">
                                            <div class="col-md-6 position-relative mb-4 mb-md-0">
                                                <ul class="nav nav-tabs benefitsTab">
                                                    <li class="nav-item">
                                                        <button class="nav-link active" data-bs-toggle="tab"
                                                            data-bs-target="#schoolTab" type="button">
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/schools-icon.svg') }}"
                                                                    alt="mittlearn-image" width="25" height="25">
                                                            </figure>
                                                            Schools
                                                        </button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-bs-toggle="tab"
                                                            data-bs-target="#studentTab" type="button">
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/student-icon1.svg') }}"
                                                                    alt="mittlearn-image" width="25" height="25">
                                                            </figure>Students
                                                        </button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-bs-toggle="tab"
                                                            data-bs-target="#parentTab" type="button">
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/parents-icon.svg') }}"
                                                                    alt="mittlearn-image" width="40" height="25">
                                                            </figure>Parents
                                                        </button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-bs-toggle="tab"
                                                            data-bs-target="#individualsTab" type="button">
                                                            <figure>
                                                                <img src="{{ asset('frontend/images/individuals-icon.svg') }}"
                                                                    alt="mittlearn-image" width="25" height="25">
                                                            </figure>Individuals
                                                        </button>
                                                    </li>
                                                </ul>
                                                <div class="arrowImg">
                                                    <lottie-player src="{{ asset('frontend/images/arrow.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 90px; height: 90px;" loop autoplay></lottie-player>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="schoolTab">
                                                        <div class="benefitContent">
                                                            <h4>Benefits for Schools</h4>
                                                            <ul>
                                                                <li>
                                                                    <strong>Expanded Curriculum :</strong>
                                                                    <p>Schools can diversify their offerings by
                                                                        incorporating
                                                                        supplementary courses,
                                                                        enriching the educational experience and catering to
                                                                        a
                                                                        broader
                                                                        range of
                                                                        student interests</p>
                                                                </li>
                                                                <li>
                                                                    <strong>Enhanced Reputation:</strong>
                                                                    <p>Providing students with opportunities to learn
                                                                        additional
                                                                        skills
                                                                        and earn
                                                                        certifications can enhance the school's reputation
                                                                        and
                                                                        attract a
                                                                        more
                                                                        diverse student body.</p>
                                                                </li>
                                                                <li>
                                                                    <strong>Cost-Efficient Training:</strong>
                                                                    <p>Schools can leverage existing talents within their
                                                                        faculty or
                                                                        tap
                                                                        into
                                                                        external expertise to provide specialized training
                                                                        without
                                                                        significant
                                                                        additional costs.</p>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="studentTab">
                                                        <div class="benefitContent">
                                                            <h4>Benefits for Students</h4>
                                                            <ul>
                                                                <li>
                                                                    <strong>Flexible Learning Environment:</strong>
                                                                    <p>Students can explore and learn new talents from the
                                                                        comfort
                                                                        of
                                                                        their homes,
                                                                        adapting their study schedule to their preferences.
                                                                    </p>
                                                                </li>
                                                                <li>
                                                                    <strong>Skill Enhancement:</strong>
                                                                    <p>Existing skills can be taken to the next level,
                                                                        allowing
                                                                        students
                                                                        to
                                                                        continually improve and excel in their chosen areas
                                                                        of
                                                                        interest.
                                                                    </p>
                                                                </li>
                                                                <li>
                                                                    <strong>Certification and Recognition:</strong>
                                                                    <p>Completion of courses with add-on quizzes and
                                                                        interactive
                                                                        worksheets leads to
                                                                        valuable certifications, showcasing their expertise
                                                                        to
                                                                        potential
                                                                        employers
                                                                        or educational institutions.</p>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="parentTab">
                                                        <div class="benefitContent">
                                                            <h4>Benefits for Parents</h4>
                                                            <ul>
                                                                <li>
                                                                    <strong>Cost-Effective:</strong>
                                                                    <p>Parents can save on commuting, material, and possibly
                                                                        tuition
                                                                        fees by opting
                                                                        for online courses, making quality education more
                                                                        affordable.
                                                                    </p>
                                                                </li>
                                                                <li>
                                                                    <strong>Supervised Learning:</strong>
                                                                    <p>Parents can monitor their child's progress and
                                                                        engagement
                                                                        in
                                                                        the
                                                                        courses,
                                                                        ensuring a productive learning experience and
                                                                        providing
                                                                        support
                                                                        as needed.
                                                                    </p>
                                                                </li>
                                                                <li>
                                                                    <strong>Diverse Learning Opportunities:</strong>
                                                                    <p>Online courses offer a wider range of subjects and
                                                                        skills,
                                                                        enabling parents
                                                                        to help their children explore various interests and
                                                                        aptitudes
                                                                        beyond the
                                                                        conventional school curriculum.</p>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="individualsTab">
                                                        <div class="benefitContent">
                                                            <h4>Benefits for Individuals</h4>
                                                            <ul>
                                                                <li>
                                                                    <strong>Holistic Skill Development:</strong>
                                                                    <p>Individuals can broaden their skill set by accessing
                                                                        courses
                                                                        that
                                                                        are not
                                                                        part of their formal education, enabling
                                                                        well-rounded
                                                                        personal
                                                                        and
                                                                        professional growth.</p>
                                                                </li>
                                                                <li>
                                                                    <strong>Tailored Learning:</strong>
                                                                    <p>Online courses allow individuals to focus on specific
                                                                        areas
                                                                        of
                                                                        interest or
                                                                        skills they want to acquire, tailoring their
                                                                        learning
                                                                        journey to
                                                                        match their
                                                                        unique aspirations.</p>
                                                                </li>
                                                                <li>
                                                                    <strong>Career Advancement:</strong>
                                                                    <p>Earning certifications from supplementary courses can
                                                                        enhance
                                                                        an
                                                                        individual's
                                                                        resume and open doors to new career opportunities
                                                                        for
                                                                        advancement within
                                                                        their current field.</p>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="exclusiveBlog">
                                    <div class="container">
                                        <div class="section-heading">
                                            <h2><span class="greenBorder"></span>
                                                Exclusive Blog</h2>
                                            <p>Get to know what's trending</p>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-7 pe-md-4">
                                                <div class="row">
                                                    @if (isset($exclusiveBlogs))
                                                        @foreach ($exclusiveBlogs as $index => $data)
                                                            <div class="col-md-6 mb-3 mb-md-0">
                                                                <div class="blogContent">
                                                                    <figure class="blogImg">
                                                                        <a
                                                                            href="{{ route('blog.details', ['slug' => $data->slug]) }}">
                                                                            @if (isset($data->blogsMedia->attachment_file))
                                                                                <img src="{{ Storage::url('uploads/blog/' . $data->blogsMedia->attachment_file) }}"
                                                                                    alt="mittlearn-image">
                                                                            @else
                                                                                <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                                                    alt="Default Image">
                                                                            @endif
                                                                        </a>
                                                                    </figure>
                                                                    <span>Technology</span>
                                                                    <h4><a
                                                                            href="{{ route('blog.details', ['slug' => $data->slug]) }}">{{ $data->title }}</a>
                                                                    </h4>
                                                                    <p>{!! $data->meta_description ?? '' !!}</p>
                                                                    <div class="blogProfile">
                                                                        <figure>
                                                                            <img src="{{ asset('frontend/images/blog-profile.jpg') }}"
                                                                                alt="mittlearn-image">
                                                                        </figure>
                                                                        <strong><b>Mittlearn</b>{{ $data->formatted_date ?? '' }}</strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif

                                                </div>
                                            </div>
                                            <div class="col-md-5 border-start ps-md-4">
                                                <ul class="recentBlogList">
                                                    @if (isset($exclusiveBlogList))
                                                        @foreach ($exclusiveBlogList as $data)
                                                            <li>
                                                                <strong>{{ $data->title ?? '' }}</strong>
                                                                <a
                                                                    href="{{ route('blog.details', ['slug' => $data->slug]) }}">Learn
                                                                    More</a>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    <div class="text-end">
                                                        <a href="{{ route('blogs') }}"
                                                            class="btn btn-success rounded-1 fs-7">
                                                            View All
                                                        </a>
                                                    </div>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </section>
    </div>
@endsection
