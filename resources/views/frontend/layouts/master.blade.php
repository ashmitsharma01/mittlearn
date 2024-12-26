<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mittlearn</title>
    <title>Mittlearn - Achieve Your Dreams by Learning New Skills.</title>
    <meta content="Online Courses" name="keywords">
    <meta name="description"
        content="Achieve Your Dreams by Learning New Skills. Mittlearn provides you the opportunity to learn new skills at the comfort of your home." />
    <!-- Favicons -->
    <link href="{{ asset('images/mittlearn-favicon.png') }}" rel="icon">
    <link href="{{ asset('images/mittlearn-favicon.png') }}" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
        href="https://rawgit.com/mikejacobson/jquery-bootstrap-scrolling-tabs/master/dist/jquery.scrolling-tabs.min.css">
    <link href="{{ asset('admin/vendor/drop-Down-Combo-Tree/comboTreeStyle.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/custom.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script type="text/javascript" src="{{ asset('frontend/js/init.js') }}"></script>

    <script>
        var base_url = "{{ url('/') . '/' }}";
        var csrf_token = "{{ csrf_token() }}";
    </script>
    @livewireStyles
</head>

<body>
    <header class="mainHeader">
        <nav class="navbar navbar-expand-md">
            <div class="container-fluid">
                <a class="navbar-brand p-0" href="{{ route('/') }}"><img
                        src="{{ asset('frontend/images/mittlearn-logo.png') }}" width="200"></a>
                <button class="navbar-toggler" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class=" navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page"
                                href="{{ route('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('about-us') ? 'active' : '' }}"
                                href="{{ route('about-us') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('blogs') ? 'active' : '' }}"
                                href="{{ route('blogs') }}">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}"
                                href="{{ route('contact-us') }}">Contact Us</a>
                        </li>
                    </ul>
                    <div class="d-flex gap-2 p-3 justify-content-center p-md-0">
                        @if (Auth::check())
                            <a href="{{ route('user.dashboard') }}" class="btn btn-primary rounded-2">Dashboard</a>
                            <!-- Cart btn -->
                            <form action="{{ route('cart') }}" method="GET">
                                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                <input type="hidden" id="guestUserId" name="session_id" value="">
                                <button class="btn btn-primary rounded-2" type="submit"><img
                                        src="{{ asset('frontend/images/cart-icon-filled.svg') }}" alt="Cart Icon"
                                        class="cart-icon" width="15"> Cart</button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary rounded-2">Register</a>
                            <a href="{{ route('login') }}" class="btn btn-success rounded-2">Login</a>
                            <form action="{{ route('cart') }}" method="GET">
                                <input type="hidden" name="user_id"
                                    value="{{ auth()->check() ? base64_encode(auth()->user()->id) : '' }}">
                                <input type="hidden" id="guestUserId" name="session_id" value="">
                                <button class="btn btn-primary rounded-2" type="submit"><img
                                        src="{{ asset('frontend/images/cart-icon-filled.svg') }}" alt="Cart Icon"
                                        class="cart-icon" width="15"> Cart</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
    </header>
    @yield('content')
    <footer class="footerMain">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4 pe-md-5 mb-4">
                    <figure>
                        <img src="{{ asset('frontend/images/mittlearn-logo.png') }}" alt="" width="200">
                    </figure>
                    <p>Mittlearn provides you the opportunity to learn new skills at the comfort of your home
                    </p>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="footLink">
                                <h3>
                                    <span class="greenBorder"></span>Blogs
                                </h3>
                                <ul>
                                    <li>
                                        <a href="{{ route('blogs') }}">All Blogs</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="footLink">
                                <h3>
                                    <span class="greenBorder"></span>Resources
                                </h3>
                                <ul>
                                    <li>
                                        <a href="{{ route('about-us') }}">Session With Expert</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('terms.condition') }}">Terms & Conditions</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="footLink">
                                <h3>
                                    <span class="greenBorder"></span>Contact Us
                                </h3>
                                <ul>
                                    <li class="d-flex gap-2">
                                        <img src="{{ asset('frontend/images/location-icon.svg') }}" width="15">
                                        {{ $links[' address'] }}
                                    </li>
                                    <li class="d-flex gap-2">
                                        <img src="{{ asset('frontend/images/call-icon.svg') }}" width="15">
                                        <a href="tel:+1800 8917070">{{ $links['contact_number'] }}</a>
                                    </li>
                                    <li class="d-flex gap-2 emailTxt">
                                        <img src="{{ asset('frontend/images/mail-icon.svg') }}" width="15">
                                        <a href="mailto:info.mittlearn@gmail.com">{{ $links['email'] }}</a>

                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="container-fluid">
            <div class="row copyrightTxt">
                <div class="col-md-6 pb-3">
                    <p class="mb-0">Copyright {{ '@' . date('Y') }} Mittlearn. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 pb-3">
                    <ul class="d-flex flex-wrap gap-2 justify-content-end">
                        <li><a target="_blank" href={{ $links['facebook'] }}><img
                                    src="{{ asset('frontend/images/facebook.svg') }}" width="10"></a>
                        </li>
                        <li><a target="_blank" href={{ $links['instagram'] }}><img
                                    src="{{ asset('frontend/images/instagram.svg') }}" width="20"></a></li>
                        <li><a target="_blank" href={{ $links['twitter'] }}><img
                                    src="{{ asset('frontend/images/twitter.svg') }}" width="20"></a>
                        </li>
                        <li><a target="_blank" href={{ $links['linkedin'] }}><img
                                    src="{{ asset('frontend/images/linkedin.svg') }}" width="20"></a></li>
                        <li><a target="_blank" href={{ $links['you_tube'] }}><img
                                    src="{{ asset('frontend/images/youtube.svg') }}" width="25"></a>
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    </footer>
    <!-- Add Livewire Scripts -->
    @livewireScripts

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://rawgit.com/mikejacobson/jquery-bootstrap-scrolling-tabs/master/dist/jquery.scrolling-tabs.min.js">
    </script>
    <script src="{{ asset('frontend/js/script.js') }}"></script>
    <script src="{{ asset('admin/vendor/drop-Down-Combo-Tree/comboTreePlugin.js') }}"></script>

    <script>
        var toggled = 1;
        // JavaScript function to toggle the display of academic content
        function toggleAcademicContent() {
            if (toggled) {
                $('.academic-content').show();
                $('.academic-nonacademic-content').hide();
            } else {
                $('.academic-content').hide();
                $('.academic-nonacademic-content').show();
            }
            toggled = !toggled;
        }
    </script>
</body>

</html>
