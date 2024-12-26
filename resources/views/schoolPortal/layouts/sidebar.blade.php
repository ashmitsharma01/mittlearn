<div class="siderBar" id="siderBar">
    <div class="sideMenu">
        <div class="sideMenuscrl">
            <ul class="menuList">
                <li>
                    <a href="{{ route('sp.dashboard') }}"
                        class="{{ request()->routeIs('sp.dashboard') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/dashboard-icon.svg') }}" width="16" class="me-2">
                        Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('sp.teacher.manager') }}"
                        class="{{ request()->routeIs('sp.teacher.manager') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/teacher-manager-icon.svg') }}" width="14" class="me-2">
                        Teacher Manager</a>
                </li>
                <li>
                    <a href="{{ route('sp.student.manager') }}"
                        class="{{ request()->routeIs('sp.student.manager') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/students-manager-icon.svg') }}" width="16"
                            class="me-2">
                        Students Manager</a>
                </li>
                <li>
                    <a href="{{ route('sp.my.courses') }}"
                        class="{{ request()->routeIs('sp.my.courses') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/my-courses-icon.svg') }}" width="18" class="me-2">
                        My Courses</a>
                </li>
                <li>
                    <a href="{{ route('daily.planner') }}"
                        class="{{ request()->routeIs('daily.planner') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/planners-manager-icon.svg') }}" width="16"
                            class="me-2">
                        Daily Planner</a>
                </li>
                <li>
                    <a href="{{ route('lesson.planner') }}"
                        class="{{ request()->routeIs('lesson.planner') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/lesson-planners-icon.svg') }}" width="16"
                            class="me-2">
                        Lesson Plan</a>
                </li>
                <li>
                    <a href="{{ route('online.class') }}"
                        class="{{ request()->routeIs('online.class') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/online-classes-icon.svg') }}" width="16" class="me-2">
                        Online Classes</a>
                </li>
                <li>
                    <a href="{{ route('content.upload') }}"
                        class="{{ request()->routeIs('content.upload') ? 'active' : '' }}"><img
                            src="{{ asset('frontend/images/content-upload-icon.svg') }}" width="16" class="me-2">
                        Content Upload</a>
                </li>
            </ul>
            {{-- <div class="paymentBox">
                <figure>
                    <img src="{{ asset('frontend/images/mittlearnround-logo.svg') }}" alt="" width="50">
                </figure>
                <p>Lorem Ipsum simply dummy</p>
                <span class="d-block fw-medium fs-8">Next payment on 9 Dec, 2024</span>
                <div class="mx-auto">
                    <a href="#" class="btn btn-primary-gradient rounded-1 w-75 fs-7 px-4 my-3 mb-2">Upgrade</a>
                </div>
                <a href="#" class="cancelBtn">Cancel</a>
            </div> --}}
        </div>
    </div>
</div>
