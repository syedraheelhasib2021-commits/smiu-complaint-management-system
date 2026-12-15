@extends('layouts.base')

@section('body')

<div class="dashboard-shell">

    @include('partials.sidebar')

    <div class="sidebar-overlay"
         id="sidebarOverlay"
         aria-hidden="true">
    </div>

    <div class="dashboard-main">

        @include('partials.dashboard-navbar')

        <main class="dashboard-content">

            @include('partials.alerts')

            @yield('content')

        </main>

    </div>

</div>

<x-confirmation-modal />

@endsection