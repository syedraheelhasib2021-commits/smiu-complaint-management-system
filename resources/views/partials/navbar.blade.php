<nav class="navbar navbar-expand-lg portal-nav sticky-top py-3">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ route('home') }}">

            <span class="brand-icon">
                <i class="bi bi-mortarboard"></i>
            </span>

            <span>
                <span class="brand-name d-block">
                    SMIU CMS
                </span>

                <span class="brand-caption d-block">
                    University Complaint Portal
                </span>
            </span>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#publicNavbar"
                aria-controls="publicNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="publicNavbar">

            <ul class="navbar-nav mx-auto mb-3 mb-lg-0">

                @php
                    $navigation = [
                        ['home', 'Home'],
                        ['about', 'About'],
                        ['how-it-works', 'How It Works'],
                        ['faq', 'FAQs'],
                        ['contact', 'Contact'],
                    ];
                @endphp

                @foreach($navigation as [$routeName, $label])

                    <li class="nav-item">

                        <a
                            class="nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}"
                            href="{{ route($routeName) }}"
                            @if(request()->routeIs($routeName))
                                aria-current="page"
                            @endif>

                            {{ $label }}

                        </a>

                    </li>

                @endforeach

            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">

                @guest

                    <a href="{{ route('admin.login') }}"
                       class="btn btn-sm btn-outline-secondary">

                        <i class="bi bi-shield-lock me-1"></i>
                        Admin

                    </a>

                    <a href="{{ route('student.login') }}"
                       class="btn btn-portal">

                        Student Login
                        <i class="bi bi-arrow-right ms-1"></i>

                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-portal">

                        <i class="bi bi-speedometer2 me-1"></i>
                        Dashboard

                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline-danger">

                            Logout

                        </button>

                    </form>

                @endguest

            </div>

        </div>

    </div>

</nav>