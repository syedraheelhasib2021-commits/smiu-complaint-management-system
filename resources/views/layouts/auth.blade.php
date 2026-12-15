@extends('layouts.base')

@section('body-class', 'd-flex flex-column min-vh-100')

@section('body')

    @include('partials.navbar')

    <main class="flex-grow-1 py-5">

        <div class="container">

            @include('partials.alerts')

            @yield('content')

        </div>

    </main>

    @include('partials.footer')

@endsection