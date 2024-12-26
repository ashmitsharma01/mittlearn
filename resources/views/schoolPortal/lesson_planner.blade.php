@extends('schoolPortal.layouts.master')
@section('content')

    <div class="dashboardMain">
        <div class="cardBox">
            <h2 class="fs-6 fw-semibold mb-3">Lesson Planner</h2>
            <div class="row  px-md-1">
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/nursery-class-icon.png') }}" alt="">
                            </figure>
                            <span>Nursery Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxorglight h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/k1-class-icon.png') }}" alt="">
                            </figure>
                            <span>K1 Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>100/210</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrnlight h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/k2-class-icon.png') }}" alt="">
                            </figure>
                            <span>K2 Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxpinklight h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/1st-class-icon.png') }}" alt="">
                            </figure>
                            <span>1st Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>200/240</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxorglight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/2nd-class-icon.png') }}" alt="">
                            </figure>
                            <span>2nd Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>185/180</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrylight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/3rd-class-icon.png') }}" alt="">
                            </figure>
                            <span>3rd Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/4th-class-icon.png') }}" alt="">
                            </figure>
                            <span>4th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>147/190</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrnlight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/5th-class-icon.png') }}" alt="">
                            </figure>
                            <span>5th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrylight h-100">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/6th-class-icon.png') }}" alt="">
                            </figure>
                            <span>6th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>185/190</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/7th-class-icon.png') }}" alt="">
                            </figure>
                            <span>7th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxpinklight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/8th-class-icon.png') }}" alt="">
                            </figure>
                            <span>8th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>147/190</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrylight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/9th-class-icon.png') }}" alt="">
                            </figure>
                            <span>9th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/10th-class-icon.png') }}" alt="">
                            </figure>
                            <span>10th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>185/190</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxorglight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/11th-class-icon.png') }}" alt="">
                            </figure>
                            <span>11th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>150/200</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 mb-3 px-md-2">
                    <div class="exploreBox boxgrnlight">
                        <div class="d-flex align-items-center gap-3">
                            <figure class="m-0">
                                <img src="{{ asset('frontend/images/12th-class-icon.png') }}" alt="">
                            </figure>
                            <span>12th Class Course</span>
                        </div>
                        <strong>Remaining Access Code <b>147/190</b></strong>
                        <a href="{{route('class.subject.planner')}}" class="btn btn-primary-gradient rounded-1 py-2" >Explore</a>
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



        // ....................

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

