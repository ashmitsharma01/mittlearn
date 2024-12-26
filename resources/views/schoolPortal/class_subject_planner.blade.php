@extends('schoolPortal.layouts.master')
@section('content')

    <div class="dashboardMain">
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('class.books')}}">Lesson Planner</a></li>
                <li class="breadcrumb-item active" aria-current="page">Class Subjects</li>
            </ol>
        </nav>
        <div class="cardBox">
            <div class="headingList my-3 mb-4">
                <figure class="m-0">
                    <img src="{{ asset('frontend/images/subject-list-icon.svg') }}" alt="" width="36">
                </figure>
                <div>
                    <h2 class="fs-6 fw-semibold m-0">7 Subject List</h2>
                    <p>Lorem Ipsum Simply dummy text for typesetting industry</p>
                </div>
            </div>
            <div class="row px-md-1">
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/hindi-img.png') }}" alt="" class="cornerImg">
                        <h6>Hindi</h6>
                        <span><b>Total Access Code</b>150 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>160 </span>
                        <a href="{{route('class.books')}}" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/english-img.png') }}" alt="" class="cornerImg">
                        <h6>English</h6>
                        <span><b>Total Access Code</b>123 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>140 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/social-studies-img.png') }}" alt="" class="cornerImg">
                        <h6>Social Studies</h6>
                        <span><b>Total Access Code</b>102 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>160 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/science-img.png') }}" alt="" class="cornerImg">
                        <h6>science</h6>
                        <span><b>Total Access Code</b>150 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>160 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/computer-img.png') }}" alt="" class="cornerImg">
                        <h6>Computer</h6>
                        <span><b>Total Access Code</b>85 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>100 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/maths-img.png') }}" alt="" class="cornerImg">
                        <h6>Maths</h6>
                        <span><b>Total Access Code</b>102 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>160 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="languageBox h-100">
                        <img src="{{ asset('frontend/images/gk-img.png') }}" alt="" class="cornerImg">
                        <h6>G. K.</h6>
                        <span><b>Total Access Code</b>67 </span>
                        <span class="text-primary"><b>Total Book Purchased</b>120 </span>
                        <a href="" class="btn btn-primary-gradient rounded-1 py-2 mt-2">Explore</a>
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
        <div class="offcanvas-body">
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


// .................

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

