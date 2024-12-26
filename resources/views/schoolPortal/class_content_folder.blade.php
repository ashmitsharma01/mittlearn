@extends('schoolPortal.layouts.master')

@section('content')

    <div class="dashboardMain">
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="content-upload.html">Content Upload</a></li>
                <li class="breadcrumb-item active" aria-current="page">K1 Class Folder</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-12">
                <div class="cardBox classDetails">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <h6 class="m-0 fw-semibold">K1 Class Folder</h6>
                        <div class="plannerHeader">
                            <span>Filter by:</span>
                            <div class="d-flex gap-md-3 flex-wrap">
                                <select class="form-select">
                                    <option selected="">Select Subject</option>
                                </select>
                                <select class="form-select">
                                    <option selected="">Select file type</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>Hindi</span>
                            <b>21 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-md-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>English</span>
                            <b>17 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>Science</span>
                            <b>21 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>Maths</span>
                            <b>17 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>Social Studies</span>
                            <b>21 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="classesCourse mb-4">
                        <div class="courseHeader">
                            <span>Computer</span>
                            <b>17 Files</b>
                        </div>
                        <hr class="my-2 mb-3">
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/audio-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>12 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/video-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                           
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/xls-img.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/wordpress-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/png-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpeg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/jpg-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                       <h6 class="fw-semibold mb-3">Teacher Manuals</h6>
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-3 mb-3 px-2">
                                <div class="classesBx">
                                    <figure>
                                        <img src="{{ asset('frontend/images/pdf-icon.svg') }}" alt="">
                                    </figure>
                                    <span>Dummy Text here</span>
                                    <p>4 Sep 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection


    