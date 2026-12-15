@extends('layouts.base')

@section('body-class', 'd-flex flex-column min-vh-100')

@section('body')

    @include('partials.navbar')

    <main class="flex-grow-1">

        @if(session('success') || session('error') || $errors->any())

            <div class="container mt-4">
                @include('partials.alerts')
            </div>

        @endif

        @yield('content')

    </main>

    @include('partials.footer')

@endsection