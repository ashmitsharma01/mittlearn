@extends('schoolPortal.layouts.master')
@section('content')


<div class="dashboardMain">
    <div class="alertsSec cardBox mb-3 d-lg-none">
        <h3 class="fs-6 fw-regular d-flex align-items-center gap-1 mb-0"><img src="{{ asset('frontend/images/alert.svg') }}" alt=""
                width="15">Alerts</h3>
        <div class="alertList">
            <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
            <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
        </div>
    </div>
    <div class="cardBox dailyPlanner">
        <div class="">
            <h2 class="fs-6 fw-semibold mb-3">Daily Planner</h2>
            <p class="text-secondary fw-medium">Select Class</p>
        </div>
        <ul class="nav nav-tabs classTabs">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#nurseryTab"
                    type="button"><span>N</span>Nursery</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#k1classTab"
                    type="button"><span>K1</span>K1 class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#k2classTab"
                    type="button"><span>K2</span>K2 class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#1stclassTab"
                    type="button"><span>1</span>1st class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#2stclassTab"
                    type="button"><span>2</span>2nd class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#3stclassTab"
                    type="button"><span>3</span>3rd class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#4stclassTab"
                    type="button"><span>4</span>4th class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#5stclassTab"
                    type="button"><span>5</span>5th class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#6stclassTab"
                    type="button"><span>6</span>6th class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#7stclassTab"
                    type="button"><span>7</span>7th class</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#8stclassTab"
                    type="button"><span>8</span>8th class</button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="nurseryTab">
                <div>
                    <div class="dailypHeader d-md-flex">
                        <div class="d-flex flex-column">
                            <span>Select Stage</span>
                        </div>                            
                        <ul class="filterButtonUl">
                            <li>
                                <button type="button" class="filterbutton active">Stage 1</button>
                            </li>
                            <li>
                                <button type="button" class="filterbutton">Stage 2</button>
                            </li>
                            <li>
                                <button type="button" class="filterbutton">Stage 3</button>
                            </li>
                            <li>
                                <button type="button" class="filterbutton">Stage 4</button>
                            </li>
                        </ul>
                    </div>
                    <div class="table-responsive tbleDiv ">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-start" style="vertical-align: middle;">Subjects </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 1 <b>Monday</span>
                                            <button type="button" class="btnremoveBg" data-bs-target="#statusMdl" data-bs-toggle="modal"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 2 <b>Tuesday</span>
                                            <button type="button" class="btnremoveBg"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th class="currentBg">
                                        <div class="d-flex justify-content-between">
                                            <span>Day 3 <b>Wednesday</span>
                                            <button type="button" class="btnremoveBg"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 4 <b>Thursday</span>
                                            <button type="button" class="btnremoveBg"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 5 <b>Friday</span>
                                            <button type="button" class="btnremoveBg"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 6 <b>Saturday</span>
                                            <button type="button" class="btnremoveBg"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 7 <b>Monday</span>
                                            <button type="button" class="btnremoveBg" data-bs-target="#statusMdl"
                                                data-bs-toggle="modal"><img src="{{ asset('frontend/images/sorting-icon.svg') }}" alt=""
                                                    width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 8 <b>Tuesday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th class="currentBg">
                                        <div class="d-flex justify-content-between">
                                            <span>Day 9 <b>Wednesday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 10 <b>Thursday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 11 <b>Friday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 12 <b>Saturday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 13 <b>Monday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 14 <b>Tuesday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 15 <b>Wednesday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-between">
                                            <span>Day 16 <b>Thursday</span>
                                            <button type="button" class="btnremoveBg"><img
                                                    src="{{ asset('frontend/images/sorting-icon.svg') }}" alt="" width="25"></button>
                                        </div>
                                    </th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start fw-semibold">Hindi</td>
                                    <td class="completedTask">
                                        <a href="{{route('chapter.details')}}">
                                            <div class="shiftBox "><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox "><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">Science</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">Social Studies</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>

                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">G.K.</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">Mathematics</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightBlue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightgreen"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightOrange"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">Computer</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightblue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start fw-semibold">Sanskrit</td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td class="completedTask">
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="currentBg">
                                        <a href="">
                                            <div class="shiftBox lightblue"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightpink"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox lightred"><strong>Chapter Title here </strong></div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="">
                                            <div class="shiftBox"><strong>Chapter Title here </strong>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="k1classTab">

            </div>
            <div class="tab-pane fade" id="k2classTab">...</div>
            <div class="tab-pane fade" id="1stclassTab">...</div>
            <div class="tab-pane fade" id="2stclassTab">...</div>
            <div class="tab-pane fade" id="3stclassTab">...</div>
            <div class="tab-pane fade" id="4stclassTab">...</div>
            <div class="tab-pane fade" id="5stclassTab">...</div>
            <div class="tab-pane fade" id="6stclassTab">...</div>
            <div class="tab-pane fade" id="7stclassTab">...</div>
            <div class="tab-pane fade" id="8stclassTab">...</div>
            <div class="tab-pane fade" id="9stclassTab">...</div>
            <div class="tab-pane fade" id="10stclassTab">...</div>
            <div class="tab-pane fade" id="11stclassTab">...</div>
            <div class="tab-pane fade" id="12stclassTab">...</div>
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
                        <input type="text" class="form-control" placeholder="2">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Start Date</label>
                        <input type="text" class="form-control" id="datepicker" placeholder="02/10/2023">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Completion Date</label>
                        <input type="text" class="form-control" id="datepicker1" placeholder="04/10/2023">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Total Periods</label>
                        <input type="text" class="form-control" placeholder="2">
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


<div class="offcanvas offcanvas-end " id="addPlanner">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fs-6 fw-semibold">Edit Planner</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body ">
        <div class="formPanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Board <b>*</b></label>
                        <select class="form-select">
                            <option selected>RBSE</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group bginput mb-3">
                        <label>Medium <b>*</b></label>
                        <select class="form-select">
                            <option selected>Hindi</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Series <b>*</b></label>
                        <select class="form-select">
                            <option selected>1</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Class <b>*</b></label>
                        <select class="form-select">
                            <option selected>Nursery</option>
                        </select>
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
<div class="offcanvas offcanvas-end " id="viewContent">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fs-6 fw-semibold">View Content</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body ">
        <div class="contentView">
            <h6>Video <strong>Documents ( <b>2</b> )</strong></h6>
            <ul class="docxList mb-3">
                <li>
                    <div class="digitalBox">
                        <figure>
                            <img src="{{ asset('frontend/images/digital-content-img1.jpg') }}" alt="">
                            <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                        </figure>
                    </div>
                </li>
                <li>
                    <div class="digitalBox">
                        <figure>
                            <img src="{{ asset('frontend/images/digital-content-img2.jpg') }}" alt="">
                            <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                        </figure>
                    </div>
                </li>
            </ul>
            <h6>PDF <strong>Documents ( <b>2</b> )</strong></h6>
            <ul class="docxList mb-3">
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.pdf</span>
                        <img src="{{ asset('frontend/images/pdf.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/pdf.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/pdf.svg') }}" width="50">
                    </button>
                </li>
            </ul>
            <h6>Word File <strong>Documents ( <b>6</b> )</strong></h6>
            <ul class="docxList mb-3">
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
                <li>
                    <button type="button" class="docxTxt">
                        <span class="fileName"><img src="{{ asset('frontend/images/file-icon.svg') }}" width="12">
                            introduction.docx</span>
                        <img src="{{ asset('frontend/images/word.svg') }}" width="50">
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="offcanvas-footer">
        <div class="d-flex align-items-center justify-content-end gap-4">
            <button type="button" class="btn-secondary rounded-1 px-5">Back</button>
        </div>
    </div>
</div>

<div class="modal fade" id="statusMdl">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="text-center">
                    <lottie-player src="../images/study-idea.json" loop="" autoplay=""
                        style="width: 130px;height: 130px;margin: auto;" background="transparent"></lottie-player>
                    <h6 class="fw-semibold">Are you sure !</h6>
                    <p>Do you want to assign off on the <br> selected Date</p>
                    <button type="button" class="btn btn-primary-gradient rounded-1"
                        data-bs-target="#studentInactive" data-bs-toggle="modal">Yes</button>
                    <div>
                        <button type="button" class="btn btnNo">No</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="changeMonth">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body p-2">
                <div class="monthHeader">
                    <span>Nov, 2024 <b> 2024</b></span>
                    <div class="arrowsMonth">
                        <a href=""><img src="{{ asset('frontend/images/month-prev-icon.svg') }}" alt="" width="28" class="me-2"></a>
                        <a href=""><img src="{{ asset('frontend/images/month-next-icon.svg') }}" alt="" width="28"></a>

                    </div>
                </div>
                <div class="text-center">
                    <ul class="monthsUl">
                        <li><a href="" class="active"> Jan</a></li>
                        <li><a href=""> Feb</a></li>
                        <li><a href=""> Mar</a></li>
                        <li><a href=""> Apr</a></li>
                        <li><a href=""> May</a></li>
                        <li><a href=""> Jun</a></li>
                        <li><a href=""> Jul</a></li>
                        <li><a href=""> Aug</a></li>
                        <li><a href=""> Sep</a></li>
                        <li><a href=""> Oct</a></li>
                        <li><a href=""> Nov</a></li>
                        <li><a href=""> Dec</a></li>
                    </ul>
                    <button type="button" class="btn btn-primary-gradient rounded-1"
                        data-bs-target="#studentInactive" data-bs-toggle="modal">Submit</button>
                    <div class="mb-3">
                        <button type="button" class="btn btnNo">No</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/variable-pie.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> --}}
<script>
    // $(function () {
    //     $("#datepicker").datepicker();
    //     $("#datepicker1").datepicker();
    // });

    // $('.toggleBtn').click(function () {
    //     $('body').toggleClass("open-sidebar");
    // });

    // $('.alertList').slick({
    //     autoplay: true,
    //     slidesToShow: 1,
    //     arrows: false,
    //     dots: false,
    //     autoplaySpeed: 0,
    //     speed: 15000,
    //     cssEase: 'linear',
    //     variableWidth: true,
    // });

    // const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    // const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))

    // $(".js-select2").select2({
    //     closeOnSelect: false,
    //     placeholder: "Select",
    //     // allowHtml: true,
    //     allowClear: false,
    //     tags: true // создает новые опции на лету
    // });

</script>
    

@endsection

