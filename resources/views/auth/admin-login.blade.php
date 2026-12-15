@extends('layouts.auth')

@section('title', 'Administrator Login')

@section('content')

    @include('auth.login-form', [
        'heading' => 'Administrator Login',
        'description' => 'Sign in to manage university complaints.',
        'icon' => 'bi-shield-lock',
        'action' => route('admin.login.store'),
        'portal' => 'admin',
    ])

@endsection