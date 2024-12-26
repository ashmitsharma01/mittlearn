@extends('frontend.layouts.master')

@section('content')
    <div>
        <div class="aboutMain">
            <div class="sliderAbout">
                <div class="item">
                    <img src="{{ asset('frontend/images/sliderOne.png') }}" alt="">
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/images/sliderTwo.png') }}" alt="">
                </div>

            </div>
            <div class="container">
                <div class="bannerTxt">
                    <div class="sliderTxt">
                        <h3>About Non Academic Course</h3>
                        <p>A revolutionary digital platform in field of education, committed on social empowerment and
                            enhancing learning capabilities</p>
                    </div>
                </div>
            </div>

        </div>


        
        <div class="aboutCourses">
            <div class="container">
                <div class="row reverseRow">
                    <div class="col-xl-9 col-lg-7">
                        <nav aria-label="breadcrumb ">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Non-Academic</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $course->course_name ?? 'No Course Name' }}</li>
                            </ol>
                        </nav>

                        <ul class="nav nav-tabs ViewTabs">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overviewTab"
                                    type="button">Overview</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#curriculumTab"
                                    type="button">Curriculum</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#instructorTab"
                                    type="button">Instructor</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#audienceTab"
                                    type="button">Audience</button>
                            </li>
                        </ul>


                        <div class="tab-content">

                            <div class="tab-pane fade show active" id="overviewTab">
                                <div class="aboutLeft position-relative">
                                    <div class="section-heading m-0 text-start pb-2">
                                        <h2 class="text-black"><span class="greenBorder"></span>
                                            About Course</h2>
                                    </div>
                                    <p>{{ $course->course_name ?? 'Lorem Ipsum Dummy Text' }}, an Indian classical dance form is a combination of drama, dance and music.
                                        This
                                        ancient
                                        dance form is used as a storytelling tool. Learning Kathak takes a lot of practice
                                        and
                                        it is
                                        extremely important to know the basics of this art form before practicing as a
                                        professional.</p>
                                    <p> Kathak includes three specific forms or gharanas or houses (families). Jaipur,
                                        Benaras
                                        and
                                        Lucknow gharanas. Each of these three gharanas carries its own unique style, Lucknow
                                        gharana
                                        depicts delicate movements, Benaras gharana is more driven towards spirituality, and
                                        Jaipur
                                        gharana has movements depicting a warrior.</p>
                                    <p> However, before you jump to the technicalities of these three variations, you need
                                        to
                                        learn the
                                        basics first. Learning Kathak not only adds a new talent to your profile but it also
                                        has
                                        the
                                        power to become your passion. Kathak also helps to strengthen your body muscles.
                                        Being a
                                        complex
                                        dance form, it is always beneficial to start learning Kathak early. It takes years
                                        and
                                        years to
                                        master this art form hence, if you start learning Kathak basics as a child, it will
                                        be
                                        easier to
                                        become a professional Kathak artist by the time you are an adult. A professional
                                        Kathak
                                        dancer
                                        knows about body postures, movements and techniques. </p>
                                    <p>Feeling overwhelmed? Don’t be. You can learn this dance from a professional with more
                                        than 10
                                        years of experience through Mittsure’s Kathak for Beginner’s course.</p>
                                    <p> Want to dance your way around Kathak? Join us today to learn Kathak at your
                                        convenience. </p>

                                    <div class="lottieCourse">
                                        <lottie-player src="{{ asset('frontend/images/wave-lines.json') }}" autoplay="" loop=""
                                            style="width: 180px; height: 70px;" background="transparent"></lottie-player>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="aboutBg">
                                        <div class="section-heading m-0 text-start pb-2">
                                            <h2 class="text-black"><span class="greenBorder"></span>
                                                About Course</h2>
                                        </div>
                                        <p>Mittsure’s Kathak for Beginners course helps you learn the basics of this skill
                                            through 30 short
                                            sessions. You can access these sessions anytime, as the course is presented in
                                            the form of videos.
                                            The
                                            run time of each video is less than 18 minutes to ensure learning is fun and
                                            less time consuming.
                                            The
                                            length of these videos does not depict the information quality. By watching each
                                            video you will be
                                            able
                                            to follow a step-by-step approach towards your Kathak journey. This course will
                                            not make you a
                                            professional but will definitely set you on the journey by teaching you the
                                            basics.You can also
                                            register
                                            for our online classes or opt for one-on-one sessions to clarify your doubts
                                            directly with the
                                            trainer.
                                        </p>
                                        <p>Wondering what you will learn in the Mittsure’s Kathak for Beginner’s course?
                                            Here is a sneak peek:
                                        </p>
                                        <p>1. You will learn the basic Kathak postures, how to perform namaskaar and the
                                            procedure for tying
                                            ankle
                                            bells (ghungroos)</p>
                                        <p>2. Learn different facial expressions, mudras, laya, abhinaya, and padsanchalan
                                        </p>
                                        <p>3. You will learn how to walk in different ways, thaat and chakkar using 5
                                            footsteps and heel.</p>
                                        <p>4. You will also learn the wrist positions along with balancing the hand position
                                            with the neck
                                            position
                                            in Madhya and Vilambhit laya </p>
                                        <p>Want to learn the techniques associated with the Kathak dance form and start your
                                            journey to become
                                            Kathak dancer? Join our Kathak for Beginners course today. Happy dancing!</p>
                                    </div>
                                </div>
                                <div class="willLearn">
                                    <div class="container">
                                        <div class="learnInner row">
                                            <div class="col-xl-7 col-md-12">
                                                <div class="section-heading m-0 text-start pb-2">
                                                    <h2 class="text-black"><span class="greenBorder"></span>
                                                        What You Will Learn</h2>
                                                </div>
                                                <p>1. The basics of Kathak postures </p>
                                                <p>2. How to tie and carry Ghongroos</p>
                                                <p>3. Learn different layas and mudras</p>
                                                <p>4. The art of storytelling through abhinays and facial expressions</p>
                                                <p>5. Balance between the neck and hand positions </p>
                                                <p>6. Count in Teentals (16 rhythms) and other different tempos </p>
                                                <p>7. Move with grace and confidence while performing Kathak</p>
                                            </div>
                                            <div class="col-xl-5 col-md-12">
                                                <div class="lottieDance">
                                                    <lottie-player src="{{asset('frontend/images/indian-dance.json')}}" autoplay="" loop=""
                                                        style="max-width: 220px; height: 100%;margin: auto;"
                                                        background="transparent"></lottie-player>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement">
                                    <div class="container">
                                        <div class="requirementInner ">
                                            <div class="section-heading m-0 text-start pb-2">
                                                <h2 class="text-black"><span class="greenBorder"></span>
                                                    Requirement</h2>
                                            </div>
                                            <p>1. High-speed internet connection for watching the videos</p>
                                            <p>2. Open space to practice dance </p>
                                            <p>3. Ghongroos or anklebells </p>
                                            <p>4. Traditional Kathak clothing is optional</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane fade" id="curriculumTab">
                                <div class="urriculumMain">
                                    <div class="headingsections">
                                        <span>30 lessons • 68h 34m total length</span>
                                        <a href="" class="expandall">Expand all sections</a>
                                    </div>
                                    <div class="accordion curriculumAcrdn" id="accordionclm">
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmOne">
                                                Lesson 1 <span>Session 1 • 34m</span>
                                            </button>
                                            <div id="clmOne" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body">
                                                    <a href="#coursePreview" data-bs-toggle="modal">
                                                        <div class="accordianInner">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <figure class="m-0">
                                                                    <img src="{{asset('frontend/images/gallery1.jpg')}}" alt="">
                                                                </figure>
                                                                <span>Ceramic How to use Ceramic Cone, Designs on Paper by
                                                                    Ceramic cone. <strong>4.6 <i
                                                                            class="bi bi-star-fill"></i></strong></span>
                                                            </div>
                                                            <b>Updated 04/2024</b>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmTwo">
                                                Lesson 2 <span>Session 2• 4h 30m</span>
                                            </button>
                                            <div id="clmTwo" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmThree">
                                                Lesson 3 <span>Session 3 • 4h 20m</span>
                                            </button>
                                            <div id="clmThree" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmFour">
                                                Lesson 4 <span>Session 4 • 34m</span>
                                            </button>
                                            <div id="clmFour" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmFive">
                                                Lesson 5 <span>Session 5 • 4h 30m</span>
                                            </button>
                                            <div id="clmFive" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmSix">
                                                Lesson 6 <span>Session 6 • 4h 20m</span>
                                            </button>
                                            <div id="clmSix" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmSeven">
                                                Lesson 7 <span>Session 7 • 34m</span>
                                            </button>
                                            <div id="clmSeven" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmEight">
                                                Lesson 8 <span>Session 8 • 4h 30m</span>
                                            </button>
                                            <div id="clmEight" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmNine">
                                                Lesson 9 <span>Session 9 • 34m</span>
                                            </button>
                                            <div id="clmNine" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#clmTen">
                                                Lesson 10 <span>Session 10 • 4h 30m</span>
                                            </button>
                                            <div id="clmTen" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionclm">
                                                <div class="accordion-body"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="instructorTab">
                            <div class="section-heading m-0 text-start pb-2">
                                <h2 class="text-black"><span class="greenBorder"></span>
                                    Instructor</h2>
                            </div>
                            @php
                                $instructor = $course->metadataValues->firstWhere('field_name', 'instructor_name');
                            @endphp
                            <p>Dance has been a passion and profession for {{ $instructor->field_value ?? 'Peter' }}, the trainer for Mittsure’s Kathak
                                course. He has been associated with dancing since 2009. She believes that dance helps
                                her to express better.</p>
                            <p>{{ $instructor->field_value ?? 'Peter' }} holds a B.A (Kathak) degree from Prayag Sangeet Samiti, Delhi. She also
                                enhanced
                                her knowledge and skill by attending numerous workshops. She attended workshops by Padma
                                Vibushan Kathak Mastero Birju Maharaj and Sadhana Kulkarni.</p>
                            <p>Priyanka Sharma’s love for dance drives her to teach students. She has been in the
                                profession
                                for
                                more than 11 years. She served as a dance teacher, instructor and Kathak teacher. She
                                also
                                believes that dance incorporates a plethora of benefits. She believes it helps students
                                stay
                                focused and disciplined and enhances their creativity. Dance is also considered a
                                physical
                                activity that helps students stay healthy and fit.</p>
                            <p>Priyanka Sharma takes pride and joy in teaching students. Apart from dancing, she
                                considers
                                her
                                decision to teach is the best. Currently, she is using Mittsure platform as a tool to
                                teach
                                students Kathak, thereby helping adults and children acquire the dancing skill.</p>
                            <p>Mittsure is happy to have her on board to help individuals learn the dance form of
                                Kathak.
                            </p>
                        </div>
                        <div class="tab-pane fade" id="audienceTab">
                            <div class="section-heading m-0 text-start pb-2">
                                <h2 class="text-black"><span class="greenBorder"></span>
                                    Audience</h2>
                            </div>
                            <p>1. children of age 3 yrs. And above</p>
                            <p>2. The course is for beginners. No knowledge of experience is required</p>
                            <p>3. Boys, girls and adults who wish to learn Kathak or brush their Kathak skills </p>
                        </div> 
                        </div>
                        <div class="needOnly">
                            <div class="container">
                                <div class="section-heading m-0 text-start pb-2">
                                    <h2 class="text-black"><span class="greenBorder"></span>
                                        You only need</h2>
                                </div>
                                <div class="row">
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="needBox h-100">
                                            <figure>
                                                <img src="{{ asset('frontend/images/desktop-icon.svg') }}" alt="" width="48">
                                            </figure>
                                            <span>Desktop/Laptop/Mobile access for an hour</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="needBox h-100">
                                            <figure>
                                                <img src="{{ asset('frontend/images/broadband-icon.svg') }}" alt="" width="60">
                                            </figure>
                                            <span>Broadband internet connection</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6 mb-3">
                                        <div class="needBox h-100">
                                            <figure>
                                                <img src="{{asset('frontend/images/headset-icon.svg')}}" alt="" width="55">
                                            </figure>
                                            <span>Headset(Not Mandatory)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-5">
                        <div class="cartsImag">
                            <figure class="imageMain">
                                <img src="{{asset('frontend/images/previous-img.png')}}" alt="">
                                <a href="" class="playBtn"><img src="{{asset('frontend/images/play-icon.svg')}}" alt="" width="35"></a>
                                <span class="prevCrs">Preview this course</span>
                            </figure>
                            <div class="cartContent">
                                <span>
                                    @php
                                        if ($course->discount_type == 'flat') {
                                            $finalPrice = $course->price - $course->discount_value;
                                        } elseif ($course->discount_type == 'percent') {
                                            $finalPrice = $course->price - (($course->discount_value / 100) * $course->price);
                                        } else {
                                            $finalPrice = $course->price;
                                        }
                                    @endphp 

                                    <b class="lineThr mb-my-3 me-2">{{ number_format($course->price) }}</b> ₹{{ number_format($finalPrice) }}

                                </span>
                                <img src="{{ asset('frontend/images/alarm-icon.svg') }}" width="15" alt="">
                                
                                {{-- <a href="" class="btn btn-primary w-100 rounded-0 fw-semibold my-3">Add to cart</a> --}}
                                
                                <div class="shareCourse">
                                    
                                    <span class="fw-semibold d-block mb-2">Share this course</span>
                                    <div class="form-group position-relative">
                                        <input type="text" class="form-control" id="shareUrl" value="{{ url()->current() }}" readonly>
                                        <button onclick="copyToClipboard()" class="btn btnCopy">Copy</button>
                                    </div>
                                    <span id="copyMessage" style="display: none; color: green;">URL copied!</span>


                                    <div class="socialCart">
                                        <a href=""><img src="{{ asset('frontend/images/facebook-cart.svg') }}" alt="" width="30"></a>
                                        <a href=""><img src="{{ asset('frontend/images/twitter-cart.svg') }}" alt="" width="30"></a>
                                        <a href=""><img src="{{ asset('frontend/images/email-cart.svg') }}" alt="" width="30"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="">
            <div class="container">
                <div class="section-heading m-0 text-start pb-2">
                    <h2 class="text-black"><span class="greenBorder"></span>
                        Relevant Academic Courses</h2>
                </div>
                <div class="row px-md-1">
                    @foreach($nonAcadCourses as $noncourse)
                        <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                            <div class="coursesBox">
                                <figure>
                                    @php
                                        $bannerImage = $noncourse->metadataValues->firstWhere('field_name', 'banner_image');
                                    @endphp
                                    @if($bannerImage)
                                        <img src="{{ Storage::url($bannerImage->field_value) }}" alt="Banner Image">
                                    @else
                                        <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                    @endif
                                </figure>

                                <div class="d-flex gap-2 justify-content-between px-2">
                                    <b>Mittlearn</b>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/heart-icon.svg') }}"
                                                alt="" width="18"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/bookmark-icon.svg') }}"
                                                alt="" width="18"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/cart-icon.svg') }}"
                                                alt="" width="18"></button>
                                    </div>
                                </div>
                                <h3 class="px-2">{{ limit_words($noncourse->course_name ?? 'No Course Name', 3) }}</h3>
                                <div class="d-flex flex-wrap gap-3 courseInfo px-2">
                                    <span><img src="{{ asset('frontend/images/lessons-icon.svg') }}"
                                            alt="" width="14"> 08
                                        Lessons</span>
                                    <span><img src="{{ asset('frontend/images/student-icon.svg') }}"
                                            alt="" width="14"> 71
                                        Students</span>
                                    <span><img src="{{ asset('frontend/images/timer-icon.svg') }}"
                                            alt="" width="14"> 43
                                        minutes</span>
                                </div>
                                <hr>
                                <div
                                    class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                    <div class="pricetag">
                                        <span>₹ {{ number_format($noncourse->price) }}</span>
                                        @php
                                            if ($noncourse->discount_type == 'flat') {
                                                $finalPrice = $noncourse->price - $noncourse->discount_value;
                                            } elseif ($noncourse->discount_type == 'percent') {
                                                $finalPrice = $noncourse->price - (($noncourse->discount_value / 100) * $noncourse->price);
                                            } else {
                                                $finalPrice = $noncourse->price;
                                            }
                                        @endphp
                                        ₹ {{ number_format($finalPrice) }}
                                    </div>
                                    <a href="{{ route('about-nonacadcourse', $noncourse->slug) }}" class="btn btn-primary-gradient rounded-1">Know more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
       
        

      
        
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $('.sliderAbout').slick({
            dots: false,
            infinite: false,
            speed: 300,
            slidesToShow: 1,
            autoplay: true,
            arrows: false,
            slidesToScroll: 1,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        infinite: false,
                        dots: false
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }

            ]
        });
        $('.studentSaySlider').slick({
            slidesToShow: 2,
            slidesToScroll: 1,
            arrows: true,
            infinite: true,
            arrows: true,
            prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="bi bi-arrow-left"></i></button>',
            nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"><i class="bi bi-arrow-right"></i></button>',
            responsive: [{
                    breakpoint: 991,
                },
                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1,
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                    }
                }
                // You can unslick at a given breakpoint now by adding:
                // settings: "unslick"
                // instead of a settings object
            ]
        });

        $('.activitieSlider').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            infinite: true,
            speed: 300,
            centerMode: true,
            arrows: true,
            centerPadding: '550px',
            prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="bi bi-arrow-left"></i></button>',
            nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"><i class="bi bi-arrow-right"></i></button>',
            responsive: [{
                    breakpoint: 1200,
                    settings: {
                        centerPadding: '450px',
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        centerPadding: '250px',
                    }
                },
                {
                    breakpoint: 767,
                    settings: {
                        centerPadding: '0',
                    }
                },

                // You can unslick at a given breakpoint now by adding:
                // settings: "unslick"
                // instead of a settings object
            ]
        });
        const horizontalAccordions = $(".accordion.programAccordion");

        horizontalAccordions.each((index, element) => {
            const accordion = $(element);
            const collapse = accordion.find(".collapse");
            const bodies = collapse.find("> *");
            accordion.height(accordion.height());
            bodies.width(bodies.eq(0).width());
            collapse.not(".show").each((index, element) => {
                $(element).parent().find("[data-bs-toggle='collapse']").addClass("collddapsed");
            });
        });
    </script>


   <!-- V Added For Copy URL Start --------------->
    <script type="text/javascript">
        function copyToClipboard() {
            const copyText = document.getElementById("shareUrl");

            copyText.select();
            copyText.setSelectionRange(0, 99999);

            document.execCommand("copy");

            const message = document.getElementById("copyMessage");
            message.style.display = "inline";

            setTimeout(() => {
                message.style.display = "none";
            }, 2000);
        }
    </script>
     <!-- V Added For Copy URL End --------------->


  @endsection