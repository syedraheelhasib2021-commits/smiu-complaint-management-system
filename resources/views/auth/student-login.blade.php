@extends('layouts.auth')

@section('title', 'Student Login')

@section('content')

    @include('auth.login-form', [
        'heading' => 'Student Login',
        'description' => 'Sign in to access your complaint portal.',
        'icon' => 'bi-mortarboard',
        'action' => route('student.login.store'),
        'portal' => 'student',
    ])

@endsection