<header id="header" @if(Route::current()->getName() != 'home') class="header-fixed" @endif>
    <div class="container-fluid">

        <div id="logo" class="pull-left">
            <h1>
                <a href="{{ route('home') }}#intro">
                    <img width="200px" src="{{ asset('/') }}img/logo.svg">
                    {{-- <span><i class="fa fa-map-marker" aria-hidden="true"></i></span>--}}
                    {{-- {{ env('APP_NAME', 'The Event') }}--}}
                </a>
            </h1>
        </div>

        <nav id="nav-menu-container">
            <ul class="nav-menu">
                <li class="menu-active"><a
                        href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#intro">Home</a></li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#about">About</a></li>
                {{-- <li><a
                        href="{{ Route::current()->getName() != 'call-for-papers' ? route('callForPepper') : '' }}">Call
                        for Papers</a></li>--}}
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#CallforPapers">Call for
                        Papers</a></li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#schedule">Schedule</a>
                </li>
                <li class="menu-has-children">
                    <a href="{{ route('proceedings') }}" target="_blank" rel="noopener">Proceedings</a>
                    <ul>
                        <li><a href="{{ route('proceedings') }}" target="_blank" rel="noopener">Interactive Flipbook</a></li>
                        <li><a href="{{ route('proceedings.pdf') }}">Download PDF</a></li>
                    </ul>
                </li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#speakers">Speakers</a>
                </li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#advisors">Advisors</a>
                </li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#organizers">Organizing
                        Committees</a></li>
                {{-- <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#venue">Venue</a></li>
                --}}
                {{-- <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#hotels">Hotels</a>
                </li>--}}
                {{-- <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#gallery">Gallery</a>
                </li>--}}
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#supporters">Partners</a>
                </li>
                <li><a href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#contact">Contact</a></li>
                {{-- <li><a href="{{  route('blogs') }}">Blogs</a></li>--}}
                {{-- <li class="buy-tickets"><a
                        href="{{ Route::current()->getName() != 'home' ? route('home') : '' }}#registration">Registration</a>
                </li>--}}
                @if(!Auth::check())
                    <li class="buy-tickets"><a href="{{ route('book-ticket') }}">Abstract Submission</a></li>
                    <li class="buy-tickets"><a href="{{ route("login") }}">Sign In</a></li>
                @else
                    <li class="buy-tickets"><a href="{{ route("admin.home") }}">Dashboard</a></li>
                    <li class="buy-tickets"><a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">Logout</a> </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endif

            </ul>
        </nav>
    </div>
</header>

<style>
    @media (min-width: 1368px) {
        #header .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
        }

        #header #logo,
        #nav-menu-container {
            float: none;
        }

        #header #logo {
            flex-shrink: 0;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }

        .nav-menu.sf-arrows > li.menu-has-children > a.sf-with-ul {
            padding-right: 22px;
        }

        .nav-menu.sf-arrows > li.menu-has-children > a.sf-with-ul:after {
            right: 6px;
        }
    }

    @media (max-width: 1560px) and (min-width: 1368px) {
        #header #logo img {
            width: 165px;
        }

        .nav-menu > li {
            margin-left: 3px;
        }

        .nav-menu > li > a {
            padding: 8px 5px;
            font-size: 13px;
        }

        .nav-menu.sf-arrows > li.menu-has-children > a.sf-with-ul {
            padding-right: 20px;
        }

        .nav-menu li.buy-tickets a {
            padding: 7px 14px;
            margin-left: 4px;
            font-size: 12.5px;
        }
    }

    @media (max-width: 1367px) {
        #nav-menu-container {
            display: none !important;
        }

        #mobile-nav-toggle {
            display: inline !important;
        }

        #header {
            background: rgba(6, 12, 34, 0.98);
            height: 70px;
            padding: 15px 0;
            transition: all 0.5s;
        }

        .nav-menu>li {
            margin-left: 4px;
        }
    }
</style>