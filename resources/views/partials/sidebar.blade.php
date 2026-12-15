@php

    $user = auth()->user();

    $isAdmin = $user->isAdmin();

    $workspaceLinks = $isAdmin
        ? [
            ['admin.dashboard', 'Dashboard', 'bi-grid'],
            ['admin.complaints.index', 'All Complaints', 'bi-inbox'],
            ['admin.categories.index', 'Manage Categories', 'bi-tags'],
            ['admin.students.index', 'Manage Students', 'bi-people'],
            ['admin.reports.index', 'Reports & Analytics', 'bi-bar-chart'],
        ]
        : [
            ['student.dashboard', 'Dashboard', 'bi-grid'],
            ['student.complaints.create', 'Submit Complaint', 'bi-file-earmark-plus'],
            ['student.complaints.index', 'My Complaints', 'bi-folder2-open'],
            ['student.complaints.track', 'Track Complaint', 'bi-search'],
        ];

    $accountLinks = [
        ['profile.edit', 'Profile Settings', 'bi-person-gear'],
        ['profile.password', 'Change Password', 'bi-key'],
    ];

@endphp

<aside class="dashboard-sidebar"
       id="dashboardSidebar"
       aria-label="Dashboard navigation">

    <div class="sidebar-brand">

        <a href="{{ route('dashboard') }}"
           class="brand-icon"
           aria-label="Dashboard home">

            <i class="bi bi-mortarboard"></i>

        </a>

        <div class="sidebar-brand-text flex-grow-1">

            <span class="brand-name d-block">
                SMIU CMS
            </span>

            <span class="brand-caption">

                {{ $isAdmin
                    ? 'Administrator Portal'
                    : 'Student Portal' }}

            </span>

        </div>

        <button class="btn btn-sm btn-outline-secondary d-lg-none"
                type="button"
                id="sidebarClose"
                aria-label="Close sidebar">

            <i class="bi bi-x-lg"></i>

        </button>

    </div>

    <div class="sidebar-scroll">

        <div class="sidebar-heading">
            Workspace
        </div>

        @foreach($workspaceLinks as [$routeName, $label, $icon])

            @if(Route::has($routeName))

                <a href="{{ route($routeName) }}"
                   class="sidebar-link {{ request()->routeIs($routeName) ? 'active' : '' }}"
                   title="{{ $label }}"
                   @if(request()->routeIs($routeName))
                       aria-current="page"
                   @endif>

                    <i class="bi {{ $icon }}"></i>

                    <span class="sidebar-label">
                        {{ $label }}
                    </span>

                </a>

            @else

                <span class="sidebar-link is-unavailable"
                      aria-disabled="true"
                      title="{{ $label }} — not implemented yet">

                    <i class="bi {{ $icon }}"></i>

                    <span class="sidebar-label">
                        {{ $label }}
                    </span>

                </span>

            @endif

        @endforeach

        <div class="sidebar-heading">
            Account
        </div>

        @foreach($accountLinks as [$routeName, $label, $icon])

            @if(Route::has($routeName))

                <a href="{{ route($routeName) }}"
                   class="sidebar-link {{ request()->routeIs($routeName) ? 'active' : '' }}"
                   title="{{ $label }}"
                   @if(request()->routeIs($routeName))
                       aria-current="page"
                   @endif>

                    <i class="bi {{ $icon }}"></i>

                    <span class="sidebar-label">
                        {{ $label }}
                    </span>

                </a>

            @else

                <span class="sidebar-link is-unavailable"
                      aria-disabled="true"
                      title="{{ $label }} — not implemented yet">

                    <i class="bi {{ $icon }}"></i>

                    <span class="sidebar-label">
                        {{ $label }}
                    </span>

                </span>

            @endif

        @endforeach

        <a href="{{ route('home') }}"
           class="sidebar-link"
           title="Public Website">

            <i class="bi bi-globe"></i>

            <span class="sidebar-label">
                Public Website
            </span>

        </a>

        <form method="POST"
              action="{{ route('logout') }}"
              data-confirm="Are you sure you want to log out?">

            @csrf

            <button type="submit"
                    class="sidebar-link w-100 border-0 bg-transparent text-danger"
                    title="Logout">

                <i class="bi bi-box-arrow-right"></i>

                <span class="sidebar-label">
                    Logout
                </span>

            </button>

        </form>

    </div>

    <div class="sidebar-footer">

        <div class="d-flex align-items-center gap-2">

            <span class="account-avatar">

                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}

            </span>

            <div class="sidebar-label overflow-hidden">

                <div class="fw-semibold text-truncate small">

                    {{ $user->name }}

                </div>

                <div class="portal-muted small">

                    {{ ucfirst($user->role) }} Account

                </div>

            </div>

        </div>

    </div>

</aside>