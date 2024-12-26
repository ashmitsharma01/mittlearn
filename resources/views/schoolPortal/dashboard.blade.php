@extends('schoolPortal.layouts.master')
@section('content')
    

    <div class="dashboardMain">
        @include('admin.layouts.flash-messages')
        <div class="row px-lg-1">
            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox adminBx h-100">
                    <div class="">
                        <h6>Hi, James Smith <lottie-player src="../images/hand.json" loop autoplay
                                style="width: 35px;height: 30px;"></lottie-player></h6>
                        <span>Always stay updated in your school admin portal</span>
                        <p>Simply dummy text of the printing and typesetting industry. Lorem Ipsum has been</p>
                    </div>
                    <img src="{{ asset('frontend/images/admin-img.png') }}" alt="" width="200">
                </div>
            </div>
            <div class="col-lg-6 px-lg-2">
                <div class="row px-md-1">
                    <div class="col-md-6 px-md-2 mb-3">
                        <div class="cardBox countBx h-100">
                            <div class="d-flex justify-content-between">
                                <figure>
                                    <img src="{{ asset('frontend/images/total-student-icon.svg') }}" alt="" width="70">
                                </figure>
                                <span>Total Students <b>{{$students}}</b></span>
                            </div>
                            <p><img src="{{ asset('frontend/images/higher-icon.svg') }}" alt="" width="14" class="me-2">10% Higher then Last
                                Month</p>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2 mb-3">
                        <div class="cardBox countBx h-100">
                            <div class="d-flex justify-content-between">
                                <figure>
                                    <img src="{{ asset('frontend/images/total-teachers-icon.svg') }}" alt="">
                                </figure>
                                <span>Total Teachers <b>{{$teachers}}</b></span>
                            </div>
                            <p><img src="{{ asset('frontend/images/less-icon.svg') }}" alt="" width="14" class="me-2">5% Less then Last Month
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2 mb-3">
                        <div class="cardBox countBx h-100">
                            <div class="d-flex justify-content-between">
                                <figure>
                                    <img src="{{ asset('frontend/images/digital-content.svg') }}" alt="">
                                </figure>
                                <span>Digital Content <b>1K</b></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2 mb-3">
                        <div class="cardBox countBx h-100">
                            <div class="d-flex justify-content-between">
                                <figure>
                                    <img src="{{ asset('frontend/images/available-access-icon.svg') }}" alt="">
                                </figure>
                                <span>Available Access <br> Code <b>500</b></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row px-lg-1">
            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx d-block d-md-flex">
                        <h4>Learning Activity</h4>
                        <div class="d-flex gap-2 mt-3 mt-md-0">
                            <select class="form-select">
                                <option selected>Select Class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <select class="form-select">
                                <option selected>Six Months</option>
                            </select>
                        </div>
                    </div>
                    <div id="learningAct" style="height: 280px;"></div>
                </div>
            </div>
            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx">
                        <h4>Best Performance</h4>
                        <div>
                            <select class="form-select" name="duration">
                                @foreach(config('constants.DURATION_TYPES') as $duration)
                                    <option value="{{ $duration['value'] }}" {{ $duration['value'] == 'weekly' ? 'selected' : '' }}>
                                        {{ $duration['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="performanceChart" style="height:280px ;"></div>
                </div>
            </div>
        </div>
        <div class="row px-lg-1">
            <div class="col-lg-4 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx">
                        <h4>Notification</h4>
                        <div class="d-flex gap-2">
                            <a href="" class="viewAll">View all</a>
                        </div>
                    </div>
                    <ul class="listingUl">
                        <li>
                            <div class="listBox">
                                <div class="">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/notification-img1.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div>
                                    <span>Next Extracurricular Class</span>
                                    <div class="iconBtm">
                                        <b><img src="{{ asset('frontend/images/notification-watch-icon.svg') }}" alt="" class="me-2">4:00
                                            PM</b>
                                        <b><img src="{{ asset('frontend/images/notification-calender-icon.svg') }}" alt="" class="me-2">25
                                            Oct</b>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="listBox">
                                <div class="">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/notification-img2.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div>
                                    <span>Scheduled Live Class</span>
                                    <div class="iconBtm">
                                        <b><img src="{{ asset('frontend/images/notification-watch-icon.svg') }}" alt="" class="me-2">2:00
                                            PM</b>
                                        <b><img src="{{ asset('frontend/images/notification-calender-icon.svg') }}" alt="" class="me-2">20
                                            Oct</b>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="listBox">
                                <div class="">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/notification-img1.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div>
                                    <span>Next Extracurricular Clubs</span>
                                    <div class="iconBtm">
                                        <b><img src="{{ asset('frontend/images/notification-watch-icon.svg') }}" alt="" class="me-2">4:00
                                            PM</b>
                                        <b><img src="{{ asset('frontend/images/notification-calender-icon.svg') }}" alt="" class="me-2">25
                                            Oct</b>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="listBox">
                                <div class="">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/notification-img2.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div>
                                    <span>Scheduled Live Class</span>
                                    <div class="iconBtm">
                                        <b><img src="{{ asset('frontend/images/notification-watch-icon.svg') }}" alt="" class="me-2">1:00
                                            PM</b>
                                        <b><img src="{{ asset('frontend/images/notification-calender-icon.svg') }}" alt="" class="me-2">24
                                            Oct</b>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="listBox">
                                <div class="">
                                    <figure class="m-0">
                                        <img src="{{ asset('frontend/images/notification-img2.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div>
                                    <span>Next Extracurricular Clubs</span>
                                    <div class="iconBtm">
                                        <b><img src="{{ asset('frontend/images/notification-watch-icon.svg') }}" alt="" class="me-2">4:00
                                            PM</b>
                                        <b><img src="{{ asset('frontend/images/notification-calender-icon.svg') }}" alt="" class="me-2">1
                                            Nov</b>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx d-block d-md-flex">
                        <h4>Overall Performance</h4>
                        <div class="d-flex align-items-center overallSelect gap-2 mt-3 mt-md-0">
                            <select class="form-select">
                                <option selected>Select class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <select class="form-select">
                                <option selected>2023</option>
                            </select>to
                            <select class="form-select">
                                <option selected>2024</option>
                            </select>
                        </div>
                    </div>
                    <div id="overallPerformance" style="height: 240px;"></div>
                </div>
            </div>
        </div>
        <div class="cardBox  mb-3">
            <div class="headingBx">
                <h4>Course Statistics</h4>
                <div class="d-flex align-items-center gap-2">
                    <select class="form-select">
                        <option selected>Nursery Class</option>
                        @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="courseStatistics" style="height: 300px;"></div>
        </div>

        <div class="row px-md-1">
            <div class="col-md-7 col-lg-8 px-md-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx">
                        <h4>Teacher Count</h4>
                        <button type="button" class="downloadBtn">
                            <img src="{{ asset('frontend/images/download.svg') }}" alt="" width="30">
                        </button>
                    </div>
                    <div id="teacherCount" style="height: 270px;"></div>
                </div>
            </div>
            <div class="col-md-5 col-lg-4 px-md-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx d-block">
                        <h4 class="mb-2">Total Students with Access Code</h4>

                        <strong class="fs-3">700</strong>
                    </div>
                    <div id="accessCode" style="height: 200px;"></div>
                    <p class="mb-0 mt-3 fs-9 text-center"><img src="{{ asset('frontend/images/chart-icon.svg') }}" width="18"> 68% more
                        earnings than last month</p>
                </div>
            </div>
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx">
                        <h4>Planned Online Classes</h4>
                        <div class="d-flex gap-2">
                            <select class="form-select">
                                <option selected>Select Class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <ul class="classesUl">
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                        <li>
                            <div class="plannedList">
                                <div class="d-flex planUser gap-2">
                                    <figure>
                                        <img src="{{ asset('frontend/images/gallery1.jpg') }}" alt="">
                                    </figure>
                                    <div>
                                        <h4>Planned Online Classes</h4>
                                        <span><img src="{{ asset('frontend/images/list-profile.jpg') }}" alt=""> Joni Iskandar</span>
                                    </div>
                                </div>
                                <strong>Duration<b>1h 35m</b></strong>
                                <strong>Scheduled Time<b>11:51 PM</b></strong>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox">
                    <div class="headingBx">
                        <h4>Student Count</h4>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select">
                                <option selected>Select Class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="downloadBtn">
                                <img src="{{ asset('frontend/images/download.svg') }}" alt="" width="30">
                            </button>
                        </div>
                    </div>
                    <div id="studentCount" style="height: 240px;"></div>

                </div>
            </div>

        </div>

        <div class="cardBox">
            <div class="headingBx pb-3">
                <h4>Total Students with active access code</h4>
                <button type="button" class="downloadBtn">
                    <img src="{{ asset('frontend/images/download.svg') }}" alt="" width="30">
                </button>
            </div>
            <div class="table-responsive tbleDiv ">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Code</th>
                            <th>Occupied</th>
                            <th>Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accessCodesClasses as $item)
                            <tr>
                                <td>{{ $item->class->name }}</td>  <!-- Class Name -->
                                <td>{{ $item->total_codes }}</td>  <!-- Total Codes -->
                                <td>{{ $item->used_codes }}</td>  <!-- Used Codes -->
                                <td>{{ $item->unused_codes }}</td>  <!-- Remaining Codes -->
                                <td class="text-success">
                                    <a href="">
                                        <img src="{{ asset('frontend/images/green-arrow.svg') }}" alt="" width="26">
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/variable-pie.js"></script>
    <script src="https://code.highcharts.com/modules/xrange.js"></script>

    <script>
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

        var chart = Highcharts.chart('accessCode', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false,
                margin: [0, 0, 0, 0]
            },
            title: {
                text: null,  // Will update this dynamically
                align: 'center',
                verticalAlign: 'middle',
                y: 50,
                style: {
                    fontSize: '25px'
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -50,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    startAngle: -100,
                    endAngle: 100,
                    center: ['50%', '75%'],
                    size: '130%',
                    borderWidth: 0,
                    borderRadius: 0
                }
            },
            series: [{
                type: 'pie',
                name: 'Browser share',
                innerSize: '60%',
                data: [
                    { name: '', y: 70, color: '#4590FE' },  // First value
                    { name: '', y: 30, color: '#D2CFCF' }
                ]
            }]
        });

        // Dynamically update the title based on the 'y' value of the first data point
        var percentage = chart.series[0].data[0].y;  // Get the 'y' value of the first data point
        chart.setTitle({ text: percentage + '%' });  // Update the title with the percentage value


        $(function () {
            Highcharts.chart('learningAct', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: null
                },
                xAxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    lineColor: '#e6e6e6'
                },
                yAxis: {
                    title: {
                        text: null
                    },
                },
                legend: {
                    enabled: true
                },
                tooltip: {
                    pointFormat: '80 Hours'
                },
                plotOptions: {
                    areaspline: {
                        lineWidth: 2,
                        marker: {
                            enabled: false, // Hides the points on the lines
                            symbol: 'circle',
                            radius: 5,
                            fillColor: '#5740B7',
                            lineColor: '#5740B7',
                            states: {
                                hover: {
                                    enabled: false
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Test', // First line
                    data: [8, 23, 9, 7, 21, 6],
                    lineColor: '#5740B7',
                    color: { // Gradient for the first line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#5740B7'],
                            [1, 'white']
                        ]
                    }
                },
                {
                    name: 'Material', // Second line
                    data: [6, 12, 5, 8, 3, 7],
                    lineColor: '#F88AE1', // Line color for the second line
                    color: { // Gradient background color for the second line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#F88AE1'], // Start color (top)
                            [1, 'white'] // End color (bottom)
                        ]
                    },
                    marker: {
                        enabled: false, // Hides points for the second line
                        fillColor: '#F88AE1',
                        lineColor: '#F88AE1'
                    }
                }]
            });
            $('.highcharts-credits').hide();
        });
        $(function () {
            Highcharts.chart('overallPerformance', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: null
                },
                xAxis: {
                    categories: ['Quarter 1', 'Quarter 2', 'Half Yearly', 'Quarter 3', 'Model', 'Final Exam'],
                    lineColor: '#e6e6e6'
                },
                yAxis: {
                    title: {
                        text: null
                    },
                },
                legend: {
                    enabled: true
                },
                tooltip: {
                    pointFormat: '80 Hours'
                },
                plotOptions: {
                    areaspline: {
                        lineWidth: 2,
                        marker: {
                            enabled: false, // Hides the points on the lines
                            symbol: 'circle',
                            radius: 5,
                            fillColor: '#A2E4CA',
                            lineColor: '#A2E4CA',
                            states: {
                                hover: {
                                    enabled: false
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Attendance', // First line
                    data: [8, 13, 9, 7, 10, 6],
                    lineColor: '#A2E4CA',
                    color: { // Gradient for the first line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#A2E4CA'],
                            [1, 'white']
                        ]
                    }
                },
                {
                    name: 'Exam Score', // Second line
                    data: [6, 9, 5, 8, 3, 7],
                    lineColor: '#909ACF', // Line color for the second line
                    color: { // Gradient background color for the second line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#909ACF'], // Start color (top)
                            [1, 'white'] // End color (bottom)
                        ]
                    },
                    marker: {
                        enabled: false, // Hides points for the second line
                        fillColor: '#F88AE1',
                        lineColor: '#F88AE1'
                    }
                }]
            });
            $('.highcharts-credits').hide();
        });



        // Data retrieved from https://gs.statcounter.com/browser-market-share#monthly-202201-202201-bar

        // Create the chart
        Highcharts.chart('courseStatistics', {
            chart: {
                type: 'column'
            },
            title: {
                align: 'left',
                text: null
            },
            subtitle: {
                align: 'left',
                text: null
            },
            accessibility: {
                announceNewData: {
                    enabled: true
                }
            },
            xAxis: {
                type: 'category'
            },
            yAxis: {
                title: {
                    text: null
                }
            },
            legend: {
                enabled: false
            },
            tooltip: {
                headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                pointFormat: '<span style="color:{point.color}">{point.name}</span>: ' +
                    '<b>{point.y:.2f}%</b> of total<br/>'
            },
           
            series: [
                {
                    name: 'Subjects',
                    colorByPoint: true,
                    data: [
                        {
                            name: 'Maths',
                            y: 63.06,
                            color: '#61F51D' // Custom color for Maths
                        },
                        {
                            name: 'English',
                            y: 19.84,
                            color: '#FC8D33' // Custom color for English
                        },
                        {
                            name: 'Science',
                            y: 30.18,
                            color: '#8345F3' // Custom color for Science
                        },
                        {
                            name: 'GK',
                            y: 54.12,
                            color: '#86D07D' // Custom color for GK
                        },
                        {
                            name: 'Hindi',
                            y: 22.33,
                            color: '#EC7172' // Custom color for Hindi
                        },
                        {
                            name: 'Social Studies',
                            y: 42.45,
                            color: '#F9DA34' // Custom color for Social Studies
                        }
                    ]
                }
            ]
        });


        $(function () {
            Highcharts.chart('teacherCount', {
                chart: {
                    type: 'area'
                },
                title: {
                    text: null
                },
                xAxis: {
                    categories: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                    lineColor: '#e6e6e6'
                },
                yAxis: {
                    title: {
                        text: null
                    },
                },
                legend: {
                    enabled: false
                },

                plotOptions: {
                    area: {
                        stacking: 'normal',
                        lineColor: '#68d590',
                        lineWidth: 2,
                        marker: {
                            lineWidth: 2,
                            lineColor: '#68d590',
                            fillColor: '#68d590'
                        }
                    }
                },

                series: [{
                    name: 'Test', // First line
                    data: [8, 23, 9, 7, 21, 6],
                    lineColor: '#68d590',
                    color: { // Gradient for the first line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#68d590'],
                            [1, 'white']
                        ]
                    }
                },
                ]
            });
            $('.highcharts-credits').hide();
        });
        $(function () {
            Highcharts.chart('studentCount', {
                chart: {
                    type: 'areaspline'
                },
                title: {
                    text: null
                },
                xAxis: {
                    categories: ['2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024'],
                },
                yAxis: {
                    title: {
                        text: null
                    },
                },
                legend: {
                    enabled: false
                },

                plotOptions: {
                    areaspline: {
                        lineWidth: 2,
                        marker: {
                            enabled: false, // Hides the points on the lines
                            symbol: 'circle',
                            radius: 5,
                            fillColor: '#fabc5b',
                            lineColor: '#fabc5b',
                            states: {
                                hover: {
                                    enabled: false
                                }
                            }
                        }
                    }
                },

                series: [{
                    name: 'Test', // First line
                    data: [80, 600, 550, 800, 690, 210, 590, 200],
                    lineColor: '#fabc5b',
                    color: { // Gradient for the first line
                        linearGradient: { x1: 0, x2: 0, y1: 0, y2: 1 },
                        stops: [
                            [0, '#fabc5b'],
                            [1, 'white']
                        ]
                    }
                },
                ]
            });
            $('.highcharts-credits').hide();
        });


        Highcharts.chart('performanceChart', {
            chart: {
                type: 'xrange',
            },
            title: {
                text: null
            },
            accessibility: {
                point: {
                    descriptionFormat: '{add index 1}. {yCategory}, from {x} to {x2}.'
                }
            },
            xAxis: {
                type: 'category',
                categories: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] // Define your week labels
            },
            yAxis: {
                title: {
                    text: null
                },
                categories: ['Class 08', 'Class 03', 'Class 04', 'Class 01', 'Class 09'], // Ensure this matches the series data
                reversed: true
            },
            legend: {
                enabled: false
            },
            tooltip: {
                useHTML: true, // Enable use of HTML for tooltip
                formatter: function () {
                    return `<div style="padding: 5px; background-color: white; border-radius: 5px;">
                        <b>${this.point.name}</b>: ${this.point.partialFill.amount * 100}%
                    </div>`;
                }
            },
            series: [{
                pointWidth: 30,
                borderRadius: 20,
                data: [{
                    x: 1, // Week 1
                    x2: 4, // Week 2
                    y: 0, // Class 08
                    partialFill: {
                        amount: .60,
                        fill: '#7642F6',
                        borderRadius: 20,
                    },
                    name: 'Math',
                    color: '#EAE2F9'
                },
                {
                    x: 0, // Week 1
                    x2: 4, // Week 2
                    y: 1, // Class 08
                    partialFill: {
                        amount: .45,
                        fill: '#FBA930'
                    },
                    name: 'GK',
                    color: '#FEEECD'
                },
                {
                    x: 2, // Week 1
                    x2: 6, // Week 2
                    y: 2, // Class 08
                    partialFill: {
                        amount: 0.50,
                        fill: '#55A1EB'
                    },
                    name: 'Science',
                    color: '#D5F3F1'
                },
                {
                    x: 1, // Week 1
                    x2: 3.5, // Week 2
                    y: 3, // Class 08
                    partialFill: {
                        amount: 0.40,
                        fill: '#55E011'
                    },
                    name: 'Hindi',
                    color: '#DBF1D2'
                },
                {
                    x: 3, // Week 1
                    x2: 6, // Week 2
                    y: 4, // Class 08
                    partialFill: {
                        amount: 0.30,
                        fill: '#FB3321'
                    },
                    name: 'English',
                    color: '#FEEFEA'
                }],
                dataLabels: {
                    enabled: true,

                    backgroundColor: '#fff', // Set background color to white
                    borderRadius: '12px', // Optional: add border radius
                    color: 'black', // Text color
                    align: 'right', // Align to the right
                    verticalAlign: 'middle', // Center vertically
                    x: -6 // Horizontal offset for right placement
                }
            }]
        });



    </script>
@endsection
