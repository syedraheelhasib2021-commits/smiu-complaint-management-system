@extends('layouts.public')

@section('title', 'Frequently Asked Questions')

@section('content')

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">Help Center</span>

        <h1>Frequently Asked Questions</h1>

        <p>
            Find answers about registration, complaint submission,
            tracking and account access.
        </p>

    </div>

</section>

<section class="section-space">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                @php
                    $questions = [
                        [
                            'Who can register?',
                            'Students can create accounts using the student registration page. This academic demonstration does not verify enrollment against official university records.',
                        ],
                        [
                            'How do I submit a complaint?',
                            'The complaint module allows authenticated students to select a category, enter complaint information and submit supporting documents.',
                        ],
                        [
                            'What is a complaint tracking ID?',
                            'A tracking ID is a unique reference assigned to a complaint. Authentication and ownership authorization are still required.',
                        ],
                        [
                            'Can I view another student’s complaint?',
                            'No. Students are intended to have access only to their own complaint records. Administrators have separate authorized access.',
                        ],
                        [
                            'Can I edit or withdraw my complaint?',
                            'Students may edit or withdraw their own pending complaints. Complaints that are already being reviewed cannot be edited by students.',
                        ],
                        [
                            'Which attachments are supported?',
                            'The planned attachment module supports JPG, JPEG, PNG and PDF files, with a maximum of five files and 5 MB per file.',
                        ],
                        [
                            'Can I register as an administrator?',
                            'No. Administrator accounts are created through a protected administrative process rather than public registration.',
                        ],
                        [
                            'How long does a complaint take to resolve?',
                            'Resolution time depends on the nature of the complaint and administrative review. This project does not guarantee a specific response time.',
                        ],
                        [
                            'Is this an official SMIU portal?',
                            'No. This is an independent academic Web Engineering demonstration project and should not be used to submit real or sensitive university complaints.',
                        ],
                    ];
                @endphp

                <div class="accordion" id="faqAccordion">

                    @foreach($questions as [$question, $answer])

                        <div class="accordion-item">

                            <h2 class="accordion-header">

                                <button
                                    type="button"
                                    class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq-{{ $loop->index }}"
                                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-controls="faq-{{ $loop->index }}">

                                    {{ $question }}

                                </button>

                            </h2>

                            <div id="faq-{{ $loop->index }}"
                                 class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                 data-bs-parent="#faqAccordion">

                                <div class="accordion-body">

                                    {{ $answer }}

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

@endsection