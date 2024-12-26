@extends('schoolPortal.layouts.master')
@section('content')

    <div class="dashboardMain">
        
        <nav aria-label="breadcrumb ">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../admin/lesson-planner.html">Lesson Planner</a></li>
                <li class="breadcrumb-item"><a href="../admin/planner-class-subject.html">Class Subjects</a></li>
                <li class="breadcrumb-item"><a href="../admin/subjects-class.html">Nursery Class</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lesson plan Details</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-8 pe-md-1 mb-3 mb-md-0">
                <div class="cardBox planDetails">
                    <h6 class="m-0 pb-3 fw-semibold">Lesson Plan Detail</h6>
                    <div class="accordion accordion-flush mb-4" id="lessonAccordion">
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#teachingAids">
                                <span class="numbaring">1</span> Teaching Aids
                            </button>
                            <div id="teachingAids" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#priorKnowledge">
                                <span class="numbaring">2</span> Prior Knowledge
                            </button>
                            <div id="priorKnowledge" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#learningObjectives">
                                <span class="numbaring">3</span> Learning Objectives
                            </button>
                            <div id="learningObjectives" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#teachingMethodology">
                                <span class="numbaring">4</span> Teaching Methodology
                            </button>
                            <div id="teachingMethodology" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#topicsCovered">
                                <span class="numbaring">5</span> Topics Covered
                            </button>
                            <div id="topicsCovered" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#conceptLearned">
                                <span class="numbaring">6</span> Concept Learned
                            </button>
                            <div id="conceptLearned" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#exercises">
                                <span class="numbaring">7</span> Exercises
                            </button>
                            <div id="exercises" class="accordion-collapse collapse" data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#classwork">
                                <span class="numbaring">8</span> Classwork
                            </button>
                            <div id="classwork" class="accordion-collapse collapse" data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#homework">
                                <span class="numbaring">9</span> Homework
                            </button>
                            <div id="homework" class="accordion-collapse collapse" data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#notes">
                                <span class="numbaring">10</span> Notes
                            </button>
                            <div id="notes" class="accordion-collapse collapse" data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#topicRelated">
                                <span class="numbaring">11</span> Topic Related Activities
                            </button>
                            <div id="topicRelated" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#screeningReview">
                                <span class="numbaring">12</span> Screening/Review
                            </button>
                            <div id="screeningReview" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#studentsBring">
                                <span class="numbaring">13</span> Students to Bring
                            </button>
                            <div id="studentsBring" class="accordion-collapse collapse"
                                data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#anyRemarks">
                                <span class="numbaring">14</span> Any Other info/ Remarks
                            </button>
                            <div id="anyRemarks" class="accordion-collapse collapse" data-bs-parent="#lessonAccordion">
                                <div class="accordion-body">
                                    <ul class="accordianUl">
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/collaborative-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>1. Collaborative learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/inquiry-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>2. Inquiry-based learning</strong>
                                                <p>An educational methodology that aims to customize learning for each
                                                    student's strengths, needs, and skills.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <figure class="m-0">
                                                <img src="{{ asset('frontend/images/personalized-learning.jpg') }}" alt="">
                                            </figure>
                                            <div>
                                                <strong>3. Personalized learning</strong>
                                                <p>A modern teaching method where students work together in groups to
                                                    solve
                                                    problems, complete tasks, or achieve common goals</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h6 class="m-0 pb-3 fw-semibold">Digital Contents</h6>
                    <div class="row px-md-1">
                        <div class="col-md-3 col-lg-3 col-xl-3 px-md-2 mb-3">
                            <div class="digitalBox">
                                <figure>
                                    <img src="{{ asset('frontend/images/digital-content-img1.jpg') }}" alt="">
                                    <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                                </figure>
                            </div>
                        </div>
                        <div class="col-md-3 col-lg-3 col-xl-3 px-md-2 mb-3">
                            <div class="digitalBox">
                                <figure>
                                    <img src="{{ asset('frontend/images/digital-content-img2.jpg') }}" alt="">
                                    <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                                </figure>
                            </div>
                        </div>
                        <div class="col-md-3 col-lg-3 col-xl-3 px-md-2 mb-3">
                            <div class="digitalBox">
                                <figure>
                                    <img src="{{ asset('frontend/images/digital-content-img1.jpg') }}" alt="">
                                    <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                                </figure>
                            </div>
                        </div>
                        <div class="col-md-3 col-lg-3 col-xl-3 px-md-2 mb-3">
                            <div class="digitalBox">
                                <figure>
                                    <img src="{{ asset('frontend/images/digital-content-img2.jpg') }}" alt="">
                                    <a href=""><img src="{{ asset('frontend/images/play-gray-icon.jpg') }}" alt=""></a>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <h6 class="m-0 pb-3 fw-semibold">Important Documents</h6>
                    <div class="footerBtn">
                        <a href="" class="btn btn-primary-gradient rounded-1">Teaching Manuals</a>
                        <a href="" class="btn btn-primary-gradient rounded-1">Olympiad Question Bank</a>
                        <a href="" class="btn btn-primary-gradient rounded-1">Question Bank</a>
                        <a href="" class="btn bg-success rounded-1"><img src="{{ asset('frontend/images/download-icon-white.svg') }}"
                                width="14" class="me-2">Download PDF</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="cardBox lessonDetail">
                    <h6 class="m-0 pb-3 fw-semibold">Lesson Detail</h6>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <figure class="m-0">
                            <img src="{{ asset('frontend/images/chepter-icon.jpg') }}" alt="" width="35">
                        </figure>
                        <span>Sample Chapter Name</span>
                    </div>
                    <strong class="mb-2">Instructor : Neha Vyas</strong>
                    <div class="actualStatus">
                        <b>Actual Status</b>
                        <span>70%</span>
                        <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="0"
                            aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 20%"></div>
                        </div>
                        <strong class="pt-2">Estimated Status ~ 100%</strong>
                    </div>
                    <div class="table-responsive tbleDiv detailTable mt-3">
                        <table class="table">
                            <tr>
                                <td>Board:</td>
                                <td>RBSE</td>
                            </tr>
                            <tr>
                                <td>Medium:</td>
                                <td>Hindi</td>
                            </tr>
                            <tr>
                                <td>Series:</td>
                                <td>A</td>
                            </tr>
                            <tr>
                                <td>Class:</td>
                                <td>Nursery</td>
                            </tr>
                            <tr>
                                <td>Subject:</td>
                                <td>Hindi</td>
                            </tr>
                            <tr>
                                <td>Chapter No:</td>
                                <td>2</td>
                            </tr>
                            <tr>
                                <td>Chapter Title:</td>
                                <td>Sample Chapter Name</td>
                            </tr>
                            <tr>
                                <td>Allotted Days:</td>
                                <td>2 Days</td>
                            </tr>
                            <tr>
                                <td>Start Date:</td>
                                <td>25/10/2023</td>
                            </tr>
                            <tr>
                                <td>End Date:</td>
                                <td>27/10/2023</td>
                            </tr>
                            <tr>
                                <td>Total Periods:</td>
                                <td>12</td>
                            </tr>

                        </table>
                    </div>
                </div>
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

        $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Select",
            // allowHtml: true,
            allowClear: false,
            tags: true // создает новые опции на лету
        });

    </script>

@endsection

