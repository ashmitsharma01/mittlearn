<header class="dashboardHead">
    <div class="leftItem">
        <a href="javascript:void(0)"><img src="{{ asset('frontend/images/mittlearn-logo.png') }}" alt=""
                width="130"></a>

    </div>
    <div class="rightItem">
        <button type="button" class="toggleBtn">
            <img src="{{ asset('frontend/images/toggletop-icon.svg') }}" alt="" width="16" class="me-md-3">
        </button>
        <div class="searchBox dropdown-menu d-md-block">
            <input type="text" class="form-control" placeholder="Search">
        </div>
        <div class="alertsSec d-lg-block d-none">
            <div class="alertList">
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
                <a href="javascript:void(0);">simply dummy text of the printing and typesetting industry.</a>
            </div>
        </div>
        <button type="button" class="searchBtn d-md-none ms-auto me-3" data-bs-toggle="dropdown"><img
                src="{{ asset('frontend/images/topsearch-icon.svg') }}" alt="img" width="20"></button>
        <a href="javascript:void(0)" class="ms-md-auto me-3 me-md-4">
        </a>
        <button class="dropdownPrf me-3" type="button" data-bs-target="#profile" data-bs-toggle="modal">
            <img src="{{ Auth::user()->image ? Storage::url('uploads/user/profile_image/' . Auth::user()->image) : asset('frontend/images/default-image.jpg') }}"
                alt="profile-image">{{ Auth::user()->name }} </button>
    </div>
</header>
