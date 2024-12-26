@extends('frontend.layouts.master')

@section('content')
    <script>
        var base_url = "{{ url('/') . '/' }}";
        var csrf_token = "{{ csrf_token() }}";
    </script>
    <div>
        <div class="courseBanner">
            <div class="container">
                <div class="bannerTxt position-relative">
                    <div class="scrollDownJson">
                        <lottie-player src="{{ asset('frontend/images/Scroll-Down.json') }}" background="transparent"
                            speed="1" style="width: 98px; height: 98px;" loop autoplay></lottie-player>
                    </div>
                    <h1>High-Demand Courses</h1>
                    <p>Empower Your Learning with Top-Selling Programs</p>
                    <span>Explore all of our courses and pick your suitable ones<br> to enroll and start earning with
                        us!</span>
                    <a href="" class="btn btn-primary-gradient rounded-1 fs-7 px-4">Explore</a>
                </div>

            </div>
        </div>

        <div class="courseSection viewCourse">
            <div class="container">
                <div class="d-md-flex justify-content-between gap-3">
                    <div class="section-heading text-start mx-0">
                        <h2 class="text-black"><span class="greenBorder"></span>
                            Top Selling Programs for Pre-School</h2>
                        <p>Explore courses from experienced, real-world experts.</p>

                    </div>
                    <div class=" d-flex align-items-center gap-3 viewCategory">
                        <label>View by Category</label>
                        <form method="GET" action="{{ request()->url() }}">
                            <select class="form-control form-select" name="sub_category_id" onchange="this.form.submit()">
                                <option value="">All Academic Courses</option>
                                @foreach ($subCategories as $subCategory)
                                    <option value="{{ $subCategory->sub_category_id }}"
                                        @if ($subCategory->sub_category_id == $selectedSubCategory) selected @endif>
                                        {{ $subCategory->sub_category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>

                <div id="loading-spinner" style="display: none; text-align: center;">
                    <img src="{{ asset('frontend/images/loader.gif') }}" alt="Loading...">
                </div>

                <div class="row px-md-1">
                    @foreach ($acadCoursesList as $course)
                        <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                            <div class="coursesBox">
                                <figure>
                                    @php
                                        $bookCoverImage = $course->metadataValues->firstWhere(
                                            'field_name',
                                            'book_cover_image',
                                        );
                                    @endphp
                                    @if ($bookCoverImage)
                                        <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                            alt="Book Cover Image">
                                    @else
                                        <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                    @endif
                                    <div class="labelTxt">Highly Demand</div>
                                </figure>

                                <h3 class="px-2">{{ limit_words($course->course_name ?? 'No Course Name', 3) }}</h3>
                                <div class="d-flex gap-2 justify-content-between px-2">
                                    <div class="blogProfile">
                                        <figure>
                                            <img src="{{ asset('frontend/images/blog-profile.jpg') }}" alt="">
                                        </figure>
                                        <strong><b>Mittlearn</b>
                                            <!-- Nursery Class -->
                                            @foreach ($course->metadataValues as $metadataValue)
                                                @if ($metadataValue->field_name == 'class' && $metadataValue->classInfo)
                                                    Class: {{ $metadataValue->classInfo->name }}
                                                @endif
                                            @endforeach
                                        </strong>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/heart-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/bookmark-icon.svg') }}" alt=""
                                                width="15"></button>
                                        {{-- <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/cart-icon.svg') }}" alt=""
                                                width="15"></button> --}}
                                        <!-- Cart Button with data attributes for item_id -->

                                        <button type="button" class="bg-transparent border-0 p-0 add-to-cart-btn"
                                            data-item-id="{{ $course->id }}">
                                            <img src="{{ asset('frontend/images/cart-icon.svg') }}" alt="Cart Icon"
                                                class="cart-icon-{{ $course->id }}" width="15">
                                        </button>
                                        <input type="hidden" name="cart_id" id="savedCartId" value="">
                                        <input type="hidden" name="user_id" id="userAuthId" value="{{ auth()->check() ? auth()->id() : null }}">
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                    <div class="pricetag">
                                        <span>₹ {{ number_format($course->price) }}</span>
                                        @php
                                            if ($course->discount_type == 'flat') {
                                                $finalPrice = $course->price - $course->discount_value;
                                            } elseif ($course->discount_type == 'percent') {
                                                $finalPrice =
                                                    $course->price - ($course->discount_value / 100) * $course->price;
                                            } else {
                                                $finalPrice = $course->price;
                                            }
                                        @endphp
                                        ₹ {{ number_format($finalPrice) }}
                                    </div>
                                    <a href="" class="btn btn-primary-gradient rounded-1">Know more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>




        <div class="courseSection bg-light py-md-5 py-4 viewCourse">
            <div class="container">
                <div class="d-md-flex justify-content-between gap-3">
                    <div class="section-heading text-start mx-0">
                        <h2 class="text-black"><span class="greenBorder"></span>
                            Top Selling Programs for Primary School</h2>
                        <p>Explore courses from experienced, real-world experts.</p>

                    </div>
                    <div class=" d-flex align-items-center gap-3 viewCategory">
                        <label>View by Category</label>
                        <select class="form-control form-select">
                            <option>All Category</option>
                            <option></option>
                            <option></option>
                            <option></option>
                        </select>
                    </div>
                </div>

                <div class="row px-md-1">

                    @foreach ($acadCoursesList as $course)
                        <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                            <div class="coursesBox">
                                <figure>
                                    @php
                                        $bookCoverImage = $course->metadataValues->firstWhere(
                                            'field_name',
                                            'book_cover_image',
                                        );
                                    @endphp
                                    @if ($bookCoverImage)
                                        <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                            alt="Book Cover Image">
                                    @else
                                        <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                    @endif
                                    <div class="labelTxt">Top Seller</div>
                                </figure>

                                <h3 class="px-2">{{ limit_words($course->course_name ?? 'No Course Name', 3) }}</h3>
                                <div class="d-flex gap-2 justify-content-between px-2">
                                    <div class="blogProfile">
                                        <figure>
                                            <img src="{{ asset('frontend/images/blog-profile.jpg') }}" alt="">
                                        </figure>
                                        <strong><b>Mittlearn</b> Nursery Class</strong>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/heart-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/bookmark-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/cart-icon.svg') }}" alt=""
                                                width="15"></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                    <div class="pricetag">
                                        <span>₹ {{ number_format($course->price) }}</span>
                                        @php
                                            if ($course->discount_type == 'flat') {
                                                $finalPrice = $course->price - $course->discount_value;
                                            } elseif ($course->discount_type == 'percent') {
                                                $finalPrice =
                                                    $course->price - ($course->discount_value / 100) * $course->price;
                                            } else {
                                                $finalPrice = $course->price;
                                            }
                                        @endphp
                                        ₹ {{ number_format($finalPrice) }}
                                    </div>
                                    <a href="" class="btn btn-primary-gradient rounded-1">Know more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <div class="courseSection viewCourse">
            <div class="container">
                <div class="d-md-flex justify-content-between gap-3">
                    <div class="section-heading text-start mx-0">
                        <h2 class="text-black"><span class="greenBorder"></span>
                            Top Selling Programs for Middle School</h2>
                        <p>Explore courses from experienced, real-world experts.</p>

                    </div>
                    <div class=" d-flex align-items-center gap-3 viewCategory">
                        <label>View by Category</label>
                        <select class="form-control form-select">
                            <option>All Category</option>
                            <option></option>
                            <option></option>
                            <option></option>
                        </select>
                    </div>
                </div>

                <div class="row px-md-1">
                    @foreach ($acadCoursesList as $course)
                        <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                            <div class="coursesBox">
                                <figure>
                                    @php
                                        $bookCoverImage = $course->metadataValues->firstWhere(
                                            'field_name',
                                            'book_cover_image',
                                        );
                                    @endphp
                                    @if ($bookCoverImage)
                                        <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                            alt="Book Cover Image">
                                    @else
                                        <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                    @endif
                                    <div class="labelTxt">Top Seller</div>
                                </figure>

                                <h3 class="px-2">{{ limit_words($course->course_name ?? 'No Course Name', 3) }}</h3>
                                <div class="d-flex gap-2 justify-content-between px-2">
                                    <div class="blogProfile">
                                        <figure>
                                            <img src="{{ asset('frontend/images/blog-profile.jpg') }}" alt="">
                                        </figure>
                                        <strong><b>Mittlearn</b> Nursery Class</strong>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/heart-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/bookmark-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0"><img
                                                src="{{ asset('frontend/images/cart-icon.svg') }}" alt=""
                                                width="15"></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                    <div class="pricetag">
                                        <span>₹ {{ number_format($course->price) }}</span>
                                        @php
                                            if ($course->discount_type == 'flat') {
                                                $finalPrice = $course->price - $course->discount_value;
                                            } elseif ($course->discount_type == 'percent') {
                                                $finalPrice =
                                                    $course->price - ($course->discount_value / 100) * $course->price;
                                            } else {
                                                $finalPrice = $course->price;
                                            }
                                        @endphp
                                        ₹ {{ number_format($finalPrice) }}
                                    </div>
                                    <a href="" class="btn btn-primary-gradient rounded-1">Know more</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="courseSection bg-light py-md-5 py-4 viewCourse">
            <div class="container">

                <div class="d-md-flex justify-content-between gap-3">
                    <div class="section-heading text-start mx-0">
                        <h2 class="text-black"><span class="greenBorder"></span>
                            Top Selling Programs for Senior School</h2>
                        <p>Explore courses from experienced, real-world experts.</p>

                    </div>
                    <div class=" d-flex align-items-center gap-3 viewCategory">
                        <label>View by Category</label>
                        <select class="form-control form-select">
                            <option>All Category</option>
                            <option></option>
                            <option></option>
                            <option></option>
                        </select>
                    </div>
                </div>

                <div class="row px-md-1">
                    @foreach ($acadCoursesList as $course)
                        <div class="col-md-6 col-lg-4 col-xl-3 px-md-2 mb-3">
                            <div class="coursesBox">
                                <figure>
                                    @php
                                        $bookCoverImage = $course->metadataValues->firstWhere(
                                            'field_name',
                                            'book_cover_image',
                                        );
                                    @endphp
                                    @if ($bookCoverImage)
                                        <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                            alt="Book Cover Image">
                                    @else
                                        <img src="{{ asset('frontend/images/default-image.jpg') }}" alt="Default Image">
                                    @endif
                                    <div class="labelTxt">Top Seller</div>
                                </figure>

                                <h3 class="px-2">{{ limit_words($course->course_name ?? 'No Course Name', 3) }}</h3>
                                <div class="d-flex gap-2 justify-content-between px-2">
                                    <div class="blogProfile">
                                        <figure>
                                            <img src="{{ asset('frontend/images/blog-profile.jpg') }}" alt="">
                                        </figure>
                                        <strong><b>Mittlearn</b> Nursery Class</strong>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/heart-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/bookmark-icon.svg') }}" alt=""
                                                width="15"></button>
                                        <button type="button" class="bg-transparent border-0 p-0">
                                            <img src="{{ asset('frontend/images/cart-icon.svg') }}" alt=""
                                                width="15"></button>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                    <div class="pricetag">
                                        <span>₹ {{ number_format($course->price) }}</span>
                                        @php
                                            $bookCoverImage = $course->metadataValues->firstWhere(
                                                'field_name',
                                                'book_cover_image',
                                            );
                                        @endphp
                                        @if ($bookCoverImage)
                                            <img src="{{ Storage::url($bookCoverImage->field_value) }}"
                                                alt="Book Cover Image">
                                        @else
                                            <img src="{{ asset('frontend/images/default-image.jpg') }}"
                                                alt="Default Image">
                                        @endif
                                        <div class="labelTxt">Top Seller</div>
                                        </figure>

                                        <h3 class="px-2">{{ limit_words($course->course_name ?? 'No Course Name', 3) }}
                                        </h3>
                                        <div class="d-flex gap-2 justify-content-between px-2">
                                            <div class="blogProfile">
                                                <figure>
                                                    <img src="{{ asset('frontend/images/blog-profile.jpg') }}"
                                                        alt="">
                                                </figure>
                                                <strong><b>Mittlearn</b> Nursery Class</strong>
                                            </div>
                                            <div class="d-flex gap-3">
                                                <button type="button" class="bg-transparent border-0 p-0"><img
                                                        src="images/heart-icon.svg" alt=""
                                                        width="15"></button>
                                                <button type="button" class="bg-transparent border-0 p-0"><img
                                                        src="images/bookmark-icon.svg" alt=""
                                                        width="15"></button>
                                                <button type="button" class="bg-transparent border-0 p-0"><img
                                                        src="images/cart-icon.svg" alt=""
                                                        width="15"></button>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex gap-2 align-items-center pb-2 justify-content-between px-2">
                                            <div class="pricetag">
                                                <span>₹ {{ number_format($course->price) }}</span>
                                                @php
                                                    if ($course->discount_type == 'flat') {
                                                        $finalPrice = $course->price - $course->discount_value;
                                                    } elseif ($course->discount_type == 'percent') {
                                                        $finalPrice =
                                                            $course->price -
                                                            ($course->discount_value / 100) * $course->price;
                                                    } else {
                                                        $finalPrice = $course->price;
                                                    }
                                                @endphp
                                                ₹ {{ number_format($finalPrice) }}
                                            </div>
                                            <a href="" class="btn btn-primary-gradient rounded-1">Know more</a>
                                        </div>
                                    </div>
                                </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
