@php
    $dashboardRoutes = ['dashboard'];
    $isShowDashboardMenu = isPermission($dashboardRoutes);
    $isActiveDashboardMenu = isActiveMenu($dashboardRoutes);

    $userRoutes = ['user.index', 'user.create', 'roles.index'];
    $isShowUserMenu = isPermission($userRoutes);
    $isActiveUserMenu = isActiveMenu($userRoutes);

    $masterRoutes = [
        'level.index',
        'level.create',
        'class.index',
        'class.create',
        'medium.index',
        'medium.create',
        'book.series.index',
        'book.series.create',
        'subject.index',
        'subject.create',
        'board.index',
        'board.create',
        'language.index',
        'language.create',
        'lesson.index',
        'lesson.create',
        'school.list',
        'bookset.index',
        'bookset.create',
        'prefix.list',
    ];
    $isShowMasterMenu = isPermission($masterRoutes);
    $isActiveMasterMenu = isActiveMenu($masterRoutes);

    $subsPlanRoutes = ['plans.index', 'plans.add'];
    $isShowSubsPlanMenu = isPermission($subsPlanRoutes);
    $isActiveSubsPlanMenu = isActiveMenu($subsPlanRoutes);

    $couponRoutes = ['coupon.index', 'coupon.create'];
    $isShowCouponMenu = isPermission($couponRoutes);
    $isActiveCouponMenu = isActiveMenu($couponRoutes);

    $plannerManagementRoutes = ['planner.index', 'planner.create'];
    // $isPlannerManagementMenu = isPermission($plannerManagementRoutes);
    $isActivePlannerManagementMenu = isActiveMenu($plannerManagementRoutes);

    $courseRoutes = ['course.index', 'course.create'];
    $isShowCourseMenu = isPermission($courseRoutes);
    $isActiveCourseMenu = isActiveMenu($courseRoutes);

    $groupRoutes = ['category.index', 'sub-category.add'];
    $isShowGroupMenu = isPermission($groupRoutes);
    $isActiveGroupMenu = isActiveMenu($groupRoutes);

    $enquiriesRoutes = ['enquiries'];
    $isShowEnquiriesMenu = isPermission($enquiriesRoutes);
    $isActiveEnquiriesMenu = isActiveMenu($enquiriesRoutes);

    $mediaGalleryRoutes = ['folder.list'];
    $isShowMediaGalleryMenu = isPermission($mediaGalleryRoutes);
    $isActiveMediaGalleryMenu = isActiveMenu($mediaGalleryRoutes);

    $rBARoutes = ['permissions.assign'];
    $isShowRBAMenu = isPermission($rBARoutes);
    $isActiveRBAMenu = isActiveMenu($rBARoutes);

    $blogRoutes = ['blog.category.index', 'blog.index'];
    $isShowBlogMenu = isPermission($blogRoutes);
    $isActiveBlogMenu = isActiveMenu($blogRoutes);

    $emailTempRoutes = [
        'sms-template.add',
        'sms-template.index',
        'email-template.index',
        'email-template.add',
        'email-template.edit',
        'sms-template.edit',
    ];
    $isShowEmailTempMenu = isPermission($emailTempRoutes);
    $isActiveEmailTempMenu = isActiveMenu($emailTempRoutes);

    $cmsPageRoutes = [
        'home.page-content',
        'cms-about.index',
        'cms.index',
        'cms.edit',
        'testimonial.index',
        'testimonial.page-content.add',
        'testimonial.page-content.edit',
        'cms-faq.index',
        'cms-faq.add',
        'cms-faq.edit',
    ];
    $isShowCmsPageMenu = isPermission($cmsPageRoutes);
    $isActiveCmsPageMenu = isActiveMenu($cmsPageRoutes);

    $cmsTestimonialRoutes = ['testimonial.index', 'testimonial.page-content.add'];
    $isShowCmsTestimonialMenu = isPermission($cmsTestimonialRoutes);
    $isActiveCmsTestimonialMenu = isActiveMenu($cmsTestimonialRoutes);

    $settingsRoutes = ['setting.add'];
    $isShowSettingsMenu = isPermission($settingsRoutes);
    $isActiveSettingsMenu = isActiveMenu($settingsRoutes);

    $holidayRoutes = ['add.holiday', 'index.holiday'];
    $isShowholidayMenu = isPermission($holidayRoutes);
    $isActiveholidayMenu = isActiveMenu($holidayRoutes);

    $accessCodeRoutes = [
        'access.code.create',
        'access.code.index',
        'access.code.edit',
        'access.code.view',
        'school.access.code',
    ];
    $isShowAccessCodeMenu = isPermission($accessCodeRoutes);
    $isActiveAccessCodeMenu = isActiveMenu($accessCodeRoutes);
@endphp

<ul class="sidebar-nav" id="sidebar-nav">
    @if ($isShowDashboardMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveDashboardMenu ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
    @endif
    @if ($isShowUserMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveUserMenu ? '' : 'collapsed' }}" data-bs-target="#user-nav"
                data-bs-toggle="collapse" href="#" aria-expanded="{{ $isActiveUserMenu ? 'true' : 'false' }}">
                <i class="bi bi-person-circle"></i><span>User Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="user-nav" class="nav-content collapse {{ $isActiveUserMenu ? 'show' : '' }}"
                data-bs-parent="#user-nav">
                <!-- Link for creating a user -->
                <li>
                    <a href="{{ route('user.create') }}" class="{{ isActiveRoute(['user.create']) }}">
                        <i class="bi bi-record-fill"></i><span>Add User</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#school-users-nav" data-bs-toggle="collapse"
                        href="#" aria-expanded="{{ $isActiveUserMenu ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>All Users</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="school-users-nav" class="nav-content collapse ps-3" data-bs-parent="#user-nav">
                        @foreach ($adminSidebarUserRoles as $role)
                            @if ($role->role_name)
                                <li>
                                    <a href="{{ route('user.index', ['role' => $role->role_slug]) }}"
                                        class="{{ isActiveRoute(['user.index', ['role' => $role->role_slug]]) }}">
                                        <i class="bi bi-circle"></i><span>{{ $role->role_name }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#system-users-nav" data-bs-toggle="collapse"
                        href="#">
                        <i class="bi bi-record-fill"></i><span>System Users</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="system-users-nav" class="nav-content collapse ps-3" data-bs-parent="#user-nav">
                        @foreach ($adminSidebarsytemUserRoles as $role)
                            @if ($role->role_name)
                                <li>
                                    <a href="{{ route('user.index', ['role' => $role->role_slug]) }}"
                                        class="{{ isActiveRoute(['user.index', ['role' => $role->role_slug]]) }}">
                                        <i class="bi bi-circle"></i><span>{{ $role->role_name }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </li>
                <!-- Link for roles management -->
                <li>
                    <a href="{{ route('roles.index') }}" class="{{ isActiveRoute(['roles.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Roles Management</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif

    {{-- @if ($isShowAccessCodeMenu) --}}
    <li class="nav-item">
        <a class="nav-link {{ $isActiveAccessCodeMenu ? '' : 'collapsed' }}" data-bs-target="#access-nav"
            data-bs-toggle="collapse" href="#">
            <i class="bi bi-journal-code"></i><span>Access Code Management</span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="access-nav" class="nav-content collapse {{ $isActiveAccessCodeMenu ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('access.code.create') }}" class="{{ isActiveRoute(['access.code.create']) }}">
                    <i class="bi bi-record-fill"></i><span>Add Access Code</span>
                </a>
            </li>
            <li>
                <a href="{{ route('access.code.index') }}" class="{{ isActiveRoute(['access.code.index']) }}">
                    <i class="bi bi-record-fill"></i><span>All Access Code</span>
                </a>
            </li>
        </ul>
    </li>
    {{-- @endif --}}

    @if ($isShowMasterMenu)
        <li class="nav-item">
            <!-- Main Master Management Menu -->
            <a class="nav-link {{ $isActiveMasterMenu ? '' : 'collapsed' }}" data-bs-target="#MasterManagement-nav"
                data-bs-toggle="collapse" href="#" aria-expanded="{{ $isActiveMasterMenu ? 'true' : 'false' }}">
                <i class="bi bi-gem"></i><span>Master Management</span>
                <i class="bi bi-chevron-down ms-auto"></i> <!-- Down arrow icon -->
            </a>
            <ul id="MasterManagement-nav" class="nav-content collapse ps-3 {{ $isActiveMasterMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">

                {{-- <------School Management component----> --}}
                <li>
                    <a href="{{ route('school.list') }}" class="{{ isActiveRoute(['school.list']) }}">
                        <i class="bi bi-record-fill"></i></i>
                        <span>School Management</span>
                    </a>
                </li>
                {{-- <------Course Level component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['level.index', 'level.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Management-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['level.index', 'level.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Course Levels</span>
                        <i class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Management-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['level.index', 'level.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('level.create') }}" class="{{ isActiveRoute(['level.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Course Level</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('level.index') }}" class="{{ isActiveRoute(['level.index']) }}">
                                <i class="bi bi-circle"></i><span>All Course Levels</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Book Set component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['bookset.index', 'bookset.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#bookset-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['bookset.index', 'bookset.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Book Sets</span>
                        <i class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="bookset-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['bookset.index', 'bookset.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('bookset.create') }}" class="{{ isActiveRoute(['bookset.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Book Set</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('bookset.index') }}" class="{{ isActiveRoute(['bookset.index']) }}">
                                <i class="bi bi-circle"></i><span>All Book Set</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Class component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['class.index', 'class.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Class-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['class.index', 'class.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Class</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Class-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['class.index', 'class.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('class.create') }}" class="{{ isActiveRoute(['class.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Class</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('class.index') }}" class="{{ isActiveRoute(['class.index']) }}">
                                <i class="bi bi-circle"></i><span>All Classes</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Medium component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['medium.index', 'medium.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Medium-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['medium.index', 'medium.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Medium</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Medium-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['medium.index', 'medium.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('medium.create') }}" class="{{ isActiveRoute(['medium.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Medium</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('medium.index') }}" class="{{ isActiveRoute(['medium.index']) }}">
                                <i class="bi bi-circle"></i><span>All Mediums</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------BookSeries component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['book.series.index', 'book.series.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#BookSeries-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['book.series.index', 'book.series.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>BookSeries</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="BookSeries-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['book.series.index', 'book.series.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('book.series.create') }}"
                                class="{{ isActiveRoute(['book.series.create']) }}">
                                <i class="bi bi-circle"></i><span>Add BookSeries</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('book.series.index') }}"
                                class="{{ isActiveRoute(['book.series.index']) }}">
                                <i class="bi bi-circle"></i><span>All BookSeries</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Subject component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['subject.index', 'subject.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Subject-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['subject.index', 'subject.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Subject</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Subject-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['subject.index', 'subject.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('subject.create') }}" class="{{ isActiveRoute(['subject.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Subject</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('subject.index') }}" class="{{ isActiveRoute(['subject.index']) }}">
                                <i class="bi bi-circle"></i><span>All Subjects</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Board component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['board.index', 'board.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Board-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['board.index', 'board.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Board</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Board-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['board.index', 'board.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('board.create') }}" class="{{ isActiveRoute(['board.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Board</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('board.index') }}" class="{{ isActiveRoute(['board.index']) }}">
                                <i class="bi bi-circle"></i><span>All Boards</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Language component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['language.index', 'language.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Language-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['language.index', 'language.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Language</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Language-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['language.index', 'language.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('language.create') }}"
                                class="{{ isActiveRoute(['language.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Language</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('language.index') }}" class="{{ isActiveRoute(['language.index']) }}">
                                <i class="bi bi-circle"></i><span>All Languages</span>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- <------Lesson Number component----> --}}
                <li>
                    <a class="nav-link {{ isActiveMenu(['lesson.index', 'lesson.create']) ? '' : 'collapsed' }}"
                        data-bs-target="#Number-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ isActiveMenu(['lesson.index', 'lesson.create']) ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Lesson Number</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Number-nav"
                        class="nav-content collapse ps-4 {{ isActiveMenu(['lesson.index', 'lesson.create']) ? 'show' : '' }}"
                        data-bs-parent="#MasterManagement-nav">
                        <li>
                            <a href="{{ route('lesson.create') }}" class="{{ isActiveRoute(['lesson.create']) }}">
                                <i class="bi bi-circle"></i><span>Add Lesson Number</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('lesson.index') }}" class="{{ isActiveRoute(['lesson.index']) }}">
                                <i class="bi bi-circle"></i><span>All Lesson Numbers</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('prefix.list') }}" class="{{ isActiveRoute(['prefix.list']) }}">
                        <i class="bi bi-record-fill"></i></i>
                        <span>Access Code Prefixes</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowSubsPlanMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveSubsPlanMenu ? '' : 'collapsed' }}" data-bs-target="#plans-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveSubsPlanMenu ? 'true' : 'false' }}">
                <i class="bi bi-collection"></i><span>Subscription Plans</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="plans-nav" class="nav-content collapse {{ $isActiveSubsPlanMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('plans.add') }}" class="{{ isActiveRoute(['plans.add']) }}">
                        <i class="bi bi-record-fill"></i><span>Add Plan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('plans.index') }}" class="{{ isActiveRoute(['plans.index']) }}">
                        <i class="bi bi-record-fill"></i><span>All Plans</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowCourseMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveCourseMenu ? '' : 'collapsed' }}" data-bs-target="#courses-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveCourseMenu ? 'true' : 'false' }}">
                <i class="bi bi-book"></i><span>Course Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="courses-nav" class="nav-content collapse {{ $isActiveCourseMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('course.create') }}" class="{{ isActiveRoute(['course.create']) }}">
                        <i class="bi bi-record-fill"></i><span>Add Course</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('course.index') }}" class="{{ isActiveRoute(['course.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Courses List</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowGroupMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveGroupMenu ? '' : 'collapsed' }}" data-bs-target="#Categories-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveGroupMenu ? 'true' : 'false' }}">
                <i class="bi bi-layer-backward"></i><span>Group Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="Categories-nav" class="nav-content collapse {{ $isActiveGroupMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                {{-- <li>
                    <a href="{{ route('sub-category.add') }}" class="{{ isActiveRoute(['sub-category.add']) }}">
                        <i class="bi bi-record-fill"></i><span>Add Parent</span>
                    </a>
                </li> --}}
                <li>
                    <a href="{{ route('category.index') }}" class="{{ isActiveRoute(['category.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Group List</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowCouponMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveCouponMenu ? '' : 'collapsed' }}" data-bs-target="#coupons-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveCouponMenu ? 'true' : 'false' }}">
                <i class="bi bi-bag-check-fill"></i><span>Coupons</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="coupons-nav" class="nav-content collapse {{ $isActiveCouponMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('coupon.create') }}" class="{{ isActiveRoute(['coupon.create']) }}">
                        <i class="bi bi-record-fill"></i><span>Add Coupon</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('coupon.index') }}" class="{{ isActiveRoute(['coupon.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Coupons List</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    {{-- @if ($isPlannerManagementMenu) --}}
    <li class="nav-item">
        <a class="nav-link {{ $isActivePlannerManagementMenu ? '' : 'collapsed' }}" data-bs-target="#planner-nav"
            data-bs-toggle="collapse" href="#"
            aria-expanded="{{ $isActivePlannerManagementMenu ? 'true' : 'false' }}">
            <i class="bi bi-calendar-event"></i><span>Planner Management</span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="planner-nav" class="nav-content collapse {{ $isActivePlannerManagementMenu ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('planner.create') }}" class="{{ isActiveRoute(['planner.create']) }}">
                    <i class="bi bi-record-fill"></i><span>Add Planner</span>
                </a>
            </li>
            <li>
                <a href="{{ route('planner.index') }}" class="{{ isActiveRoute(['planner.index']) }}">
                    <i class="bi bi-record-fill"></i><span>Planner List</span>
                </a>
            </li>
        </ul>
    </li>
    {{-- @endif --}}
    {{--  @if ($isShowholidayMenu)  --}}
    <li class="nav-item">
        <a class="nav-link {{ $isActiveholidayMenu ? '' : 'collapsed' }}" data-bs-target="#holiday-nav"
            data-bs-toggle="collapse" href="#" aria-expanded="{{ $isActiveholidayMenu ? 'true' : 'false' }}">
            <i class="ri-community-line"></i><span>Holiday Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="holiday-nav" class="nav-content collapse {{ $isActiveholidayMenu ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('add.holiday') }}" class="{{ isActiveRoute(['add.holiday']) }}">
                    <i class="bi bi-record-fill"></i><span>Add Holiday</span>
                </a>
            </li>
            <li>
                <a href="{{ route('index.holiday') }}" class="{{ isActiveRoute(['index.holiday']) }}">
                    <i class="bi bi-record-fill"></i><span>Holiday List</span>
                </a>
            </li>
        </ul>
    </li>
    {{--  @endif  --}}
    {{-- @if ($isShowMediaGalleryMenu) --}}
            <li class="nav-item">
                <a class="nav-link {{ $isActiveMediaGalleryMenu ? 'active' : '' }}" href="{{ route('folder.list') }}">
                    <i class="bi bi-gear"></i><span>Media Gallery</span>
                </a>
            </li>
        {{-- @endif --}}
    @if ($isShowEnquiriesMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveEnquiriesMenu ? 'active' : '' }}" href="{{ route('enquiries') }}">
                <i class="bi bi-gear"></i><span>Contact Page Enquiries</span>
            </a>
        </li>
        @endif
        
    @if ($isShowRBAMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveRBAMenu ? 'active' : '' }}" href="{{ route('permissions.assign') }}">
                <i class="bi bi-shield-lock"></i>
                <span>Role Base Access</span>
            </a>
        </li>
    @endif
    @if ($isShowBlogMenu)
        {{-- <------Blog component----> --}}
        <li class="nav-item">
            <a class="nav-link {{ $isActiveBlogMenu ? '' : 'collapsed' }}" data-bs-target="#Blog-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveBlogMenu ? 'true' : 'false' }}">
                <i class="bi bi-chat-square-text"></i><span>Blog Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="Blog-nav" class="nav-content collapse {{ $isActiveBlogMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('blog.category.index') }}"
                        class="{{ isActiveRoute(['blog.category.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Blog Categories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('blog.index') }}" class="{{ isActiveRoute(['blog.index']) }}">
                        <i class="bi bi-record-fill"></i><span>All Blogs</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowEmailTempMenu)
        <!-- Email Components -->
        <li class="nav-item">
            <a class="nav-link {{ $isActiveEmailTempMenu ? '' : 'collapsed' }}" data-bs-target="#EmailTemplate-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveEmailTempMenu ? 'true' : 'false' }}">
                <i class="bi bi-layout-text-window-reverse"></i><span>Alert Templates</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="EmailTemplate-nav" class="nav-content collapse {{ $isActiveEmailTempMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('email-template.add') }}"
                        class="{{ isActiveRoute(['email-template.add']) }}">
                        <i class="bi bi-record-fill"></i><span>Add Email Template </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('email-template.index') }}"
                        class="{{ isActiveRoute(['email-template.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Email Templates</span>
                    </a>
                </li>
                {{-- <li>
                    <a href="{{ route('sms-template.index') }}"
                        class="{{ isActiveRoute(['sms-template.index']) }}">
                        <i class="bi bi-record-fill"></i><span> SMS Templates </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sms-template.add') }}" class="{{ isActiveRoute(['sms-template.add']) }}">
                        <i class="bi bi-record-fill"></i><span> Add SMS Template </span>
                    </a>
                </li> --}}
            </ul>
        </li>
    @endif
    @if ($isShowCmsPageMenu)
        <li class="nav-item">
            <a class="nav-link {{ $isActiveCmsPageMenu ? '' : 'collapsed' }}" data-bs-target="#Cms-nav"
                data-bs-toggle="collapse" href="#"
                aria-expanded="{{ $isActiveCmsPageMenu ? 'true' : 'false' }}">
                <i class="bi bi-wrench"></i><span>Page Managment</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="Cms-nav" class="nav-content collapse {{ $isActiveCmsPageMenu ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('home.page-content') }}" class="{{ isActiveRoute(['home.page-content']) }}">
                        <i class="bi bi-circle"></i><span>Home Page Content</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cms-about.index') }}" class="{{ isActiveRoute(['cms-about.index']) }}">
                        <i class="bi bi-record-fill"></i><span>About-us Page</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('cms.index') }}" class="{{ isActiveRoute(['cms.index']) }}">
                        <i class="bi bi-record-fill"></i><span>Other CMS Pages</span>
                    </a>
                </li>
                <!-- Testimonial Content -->
                <li>
                    <a class="nav-link {{ $isActiveCmsTestimonialMenu ? '' : 'collapsed' }}"
                        data-bs-target="#Testimonial-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="{{ $isActiveCmsTestimonialMenu ? 'true' : 'false' }}">
                        <i class="bi bi-record-fill"></i><span>Testimonial Content</span><i
                            class="bi bi-chevron-down ms-auto fs-6"></i>
                    </a>
                    <ul id="Testimonial-nav"
                        class="nav-content collapse ps-4 {{ $isActiveCmsTestimonialMenu ? 'show' : '' }}"
                        data-bs-parent="#WebsitePage-nav">
                        <li>
                            <a href="{{ route('testimonial.page-content.add') }}"
                                class="{{ isActiveRoute(['testimonial.page-content.add']) }}">
                                <i class="bi bi-circle"></i><span>Add Content </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('testimonial.index') }}"
                                class="{{ isActiveRoute(['testimonial.index']) }}">
                                <i class="bi bi-circle"></i><span> Content</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('cms-faq.index') }}" class="{{ isActiveRoute(['cms-faq.index']) }}">
                        <i class="bi bi-record-fill"></i><span>FAQs</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if ($isShowSettingsMenu)
        <li class="nav-item">
            <a href="{{ route('setting.add') }}" class="nav-link {{ $isActiveSettingsMenu ? 'active' : '' }}">
                <i class="bi bi-gear"></i><span>Settings</span>
            </a>
        </li>
    @endif

</ul>
