@extends('schoolPortal.layouts.master')
@section('content')

    <div class="dashboardMain">
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../admin/lesson-planner.html">Lesson Planner</a></li>
                <li class="breadcrumb-item"><a href="../admin/planner-class-subject.html">Class Subjects</a></li>
                <li class="breadcrumb-item active" aria-current="page">Nursery Class</li>
            </ol>
        </nav>
        <div class="cardBox myCourses">
            <div class="d-md-flex align-items-center justify-content-between mb-3">
                <h2 class="fs-6 fw-semibold">Nursery Class</h2>
                <div class="d-flex gap-2 align-items-center coursesFilter">
                    <label>Filter by:</label>
                    <select class="form-select">
                        <option>Board</option>
                    </select>
                    <select class="form-select">
                        <option>Medium</option>
                    </select>
                    <select class="form-select">
                        <option>Class</option>
                    </select>
                    <select class="form-select">
                        <option>Subject</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive tbleDiv ">
                <table class="table ">
                    <thead>
                        <tr>
                            <th>Book Name</th>
                            <th>Subject</th>
                            <th>Access Code</th>
                            <th>Remaining A.C.</th>
                            <th>Total Chapters</th>
                            <th>Content Group</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center myCourseLft">
                                    <figure>
                                        <img src="{{ asset('frontend/images/akshar-gyan.jpg') }}">
                                    </figure>
                                    <div class="coursesName">
                                        <h3>Akshar Gyan</h3>
                                        <p>Book Product code: ABC12345</p>
                                        <p>Session: 2023-2024</p>
                                    </div>
                                </div>
                            </td>
                            <td>Hindi</td>
                            <td>55</td>
                            <td>05</td>
                            <td>12</td>
                            <td>Academic</td>
                            <td>
                                <div class="dropdown">
                                    <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <img src="{{ asset('frontend/images/action-icon.svg') }}" alt="" width="28">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{route('lesson.view')}}">View
                                                Details</a></li>
                                        <li><a class="dropdown-item" href="#viewAccess" data-bs-toggle="offcanvas">View
                                                Access Code</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#editPlanner" data-bs-toggle="offcanvas">View
                                            Edit Planner</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center myCourseLft">
                                    <figure>
                                        <img src="{{ asset('frontend/images/alphabet-writing.jpg') }}">
                                    </figure>
                                    <div class="coursesName">
                                        <h3>Alphabet Writing Capital Letter</h3>
                                        <p>Book Product code: ABC12345</p>
                                        <p>Session: 2023-2024</p>
                                    </div>
                                </div>
                            </td>
                            <td>English</td>
                            <td>50</td>
                            <td>12</td>
                            <td>20</td>
                            <td>Academic</td>
                            <td>
                                <div class="dropdown">
                                    <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <img src="{{ asset('frontend/images/action-icon.svg') }}" alt="" width="28">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="../admin/lesson-view-details.html">View
                                                Details</a></li>
                                        <li><a class="dropdown-item" href="#viewAccess" data-bs-toggle="offcanvas">View
                                                Access Code</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#editPlanner" data-bs-toggle="offcanvas">View
                                            Edit Planner</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center myCourseLft">
                                    <figure>
                                        <img src="{{ asset('frontend/images/balgeet-a.jpg') }}">
                                    </figure>
                                    <div class="coursesName">
                                        <h3>Balgeet A</h3>
                                        <p>Book Product code: ABC12345</p>
                                        <p>Session: 2023-2024</p>
                                    </div>
                                </div>
                            </td>
                            <td>Hindi</td>
                            <td>55</td>
                            <td>05</td>
                            <td>12</td>
                            <td>Academic</td>
                            <td>
                                <div class="dropdown">
                                    <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <img src="{{ asset('frontend/images/action-icon.svg') }}" alt="" width="28">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="../admin/lesson-view-details.html">View
                                                Details</a></li>
                                        <li><a class="dropdown-item" href="#viewAccess" data-bs-toggle="offcanvas">View
                                                Access Code</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#editPlanner" data-bs-toggle="offcanvas">View
                                            Edit Planner</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center myCourseLft">
                                    <figure>
                                        <img src="{{ asset('frontend/images/extra-curricular-activities.jpg') }}">
                                    </figure>
                                    <div class="coursesName">
                                        <h3>Videos for Extra Curricular Activities</h3>
                                        <p>Book Product code: ABC12345</p>
                                        <p>Session: 2023-2024</p>
                                    </div>
                                </div>
                            </td>
                            <td>English</td>
                            <td>55</td>
                            <td>10</td>
                            <td>12</td>
                            <td>Academic</td>
                            <td>
                                <div class="dropdown">
                                    <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <img src="{{ asset('frontend/images/action-icon.svg') }}" alt="" width="28">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#editDetails" data-bs-toggle="offcanvas">View
                                                Details</a></li>
                                        <li><a class="dropdown-item" href="#viewAccess" data-bs-toggle="offcanvas">View
                                                Access Code</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#editPlanner" data-bs-toggle="offcanvas">View
                                            Edit Planner</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
                            <th colspan="3">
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
                            <th>Redeemed Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><a href=""><u>Manish Prajapat</u></a></td>
                            <td>12/03/2023</td>
                            <td>1234</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Vidhi Yadav</u></a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Richi Jain</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Nishta Sharma</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Manish Prajapat</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Rishika Pareek</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Dhwani Sharma</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="notassignStatus">Assign</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Pankaj Gupta</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
                            <td>
                                <div class="assignStatus">Assigned</div>
                            </td>
                        </tr>
                        <tr>
                            <td><a href="">Rishika Pareek</a></td>
                            <td>1234</td>
                            <td>12/03/2023</td>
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
    <div class="offcanvas offcanvas-end " id="editPlanner">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-semibold">Edit Planner</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body ">
            <div class="formPanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Allotted Days</label>
                            <input type="text" class="form-control" value="1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Start Date</label>
                            <input type="text" class="form-control" value="02/10/2023">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Completion Date</label>
                            <input type="text" class="form-control" value="04/10/2023">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label>Total Periods</label>
                            <input type="text" class="form-control" value="2">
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
            if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
            } else {
                fileNameSpan.textContent = 'Enter here';
            }
        });

    </script>

@endsection
