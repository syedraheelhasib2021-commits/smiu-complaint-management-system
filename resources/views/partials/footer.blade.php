<footer class="portal-footer pt-5 pb-3">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <a href="{{ route('home') }}"
                   class="d-inline-flex align-items-center gap-2 mb-3">

                    <span class="brand-icon">
                        <i class="bi bi-mortarboard"></i>
                    </span>

                    <span class="brand-name">
                        SMIU CMS
                    </span>

                </a>

                <p class="portal-muted"
                   style="max-width: 360px;">

                    A university complaint management platform
                    designed to demonstrate structured complaint
                    handling, accountability and transparent
                    communication.

                </p>

                <span class="badge status-in_progress">
                    Web Engineering Academic Project
                </span>

            </div>

            <div class="col-6 col-lg-2">

                <h2 class="h6 mb-3">Explore</h2>

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">About</a>
                    </li>

                    <li>
                        <a href="{{ route('how-it-works') }}">
                            How It Works
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('faq') }}">FAQs</a>
                    </li>

                </ul>

            </div>

            <div class="col-6 col-lg-2">

                <h2 class="h6 mb-3">Portal</h2>

                <ul class="footer-links">

                    @guest

                        <li>
                            <a href="{{ route('student.login') }}">
                                Student Login
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('student.register') }}">
                                Register
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.login') }}">
                                Admin Login
                            </a>
                        </li>

                    @else

                        <li>
                            <a href="{{ route('dashboard') }}">
                                My Dashboard
                            </a>
                        </li>

                    @endguest

                    <li>
                        <a href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                </ul>

            </div>

            <div class="col-lg-3">

                <h2 class="h6 mb-3">University</h2>

                <p class="mb-2">
                    Sindh Madressatul Islam University
                </p>

                <p class="small portal-muted">
                    Karachi, Pakistan
                </p>

                <a href="https://www.smiu.edu.pk/"
                   target="_blank"
                   rel="noopener noreferrer">

                    Official University Website
                    <i class="bi bi-box-arrow-up-right ms-1"></i>

                </a>

            </div>

        </div>

        <hr class="mt-4">

        <div class="d-flex flex-wrap justify-content-between gap-2 small">

            <span>
                &copy; {{ date('Y') }} SMIU Complaint Management System.
            </span>

            <span>
                Independent academic demonstration. Not an official university portal.
            </span>

        </div>

    </div>

</footer>