@extends('layouts.public')

@section('title', 'Contact Information')

@section('content')

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">Get in Touch</span>

        <h1>Contact Information</h1>

        <p>

            University contact details and information
            about this academic demonstration.

        </p>

    </div>

</section>

<section class="section-space">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">

                <article class="feature-card">

                    <span class="feature-icon icon-purple mb-3">

                        <i class="bi bi-geo-alt"></i>

                    </span>

                    <h2 class="h5">University Address</h2>

                    <p class="portal-muted mb-0">

                        Sindh Madressatul Islam University<br>
                        Hasrat Mohani Road<br>
                        Karachi-74000, Pakistan

                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-4">

                <article class="feature-card">

                    <span class="feature-icon icon-green mb-3">

                        <i class="bi bi-telephone"></i>

                    </span>

                    <h2 class="h5">General Inquiries</h2>

                    <a href="tel:+9221111111885">
                        (021) 111-11-1885
                    </a>

                    <p class="portal-muted mt-2 mb-0">

                        General university contact number.

                    </p>

                </article>

            </div>

            <div class="col-md-6 col-lg-4">

                <article class="feature-card">

                    <span class="feature-icon icon-blue mb-3">

                        <i class="bi bi-envelope"></i>

                    </span>

                    <h2 class="h5">Email and Website</h2>

                    <p>

                        <a href="mailto:info@smiu.edu.pk">
                            info@smiu.edu.pk
                        </a>

                    </p>

                    <a href="https://www.smiu.edu.pk/"
                       target="_blank"
                       rel="noopener noreferrer">

                        Official University Website
                        <i class="bi bi-box-arrow-up-right ms-1"></i>

                    </a>

                </article>

            </div>

        </div>

        <div class="portal-card mt-5">

            <h2 class="h4">

                <i class="bi bi-info-circle text-accent me-2"></i>

                About This Project

            </h2>

            <p class="portal-muted">

                The SMIU Complaint Management System is an
                independent academic Web Engineering project.
                It is not operated as an official university
                complaint service.

            </p>

            <p class="portal-muted mb-0">

                Please use official university communication
                channels for genuine university concerns.
                Do not upload real confidential documents
                to this demonstration system.

            </p>

        </div>

    </div>

</section>

@endsection