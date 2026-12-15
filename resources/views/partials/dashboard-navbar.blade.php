<header class="dashboard-header">

    <div class="d-flex align-items-center gap-3">

        <button type="button"
                class="btn-icon"
                id="sidebarToggle"
                aria-label="Toggle sidebar"
                aria-controls="dashboardSidebar"
                aria-expanded="true">

            <i class="bi bi-list fs-4"></i>

        </button>

        <div>

            <div class="fw-semibold small">

                {{ auth()->user()->isAdmin()
                    ? 'Administrator Portal'
                    : 'Student Portal' }}

            </div>

            <div class="portal-muted small d-none d-sm-block">

                @yield('title', 'Dashboard')

            </div>

        </div>

    </div>

    <div class="dropdown">

        <button type="button"
                class="btn btn-portal-outline dropdown-toggle
                       d-flex align-items-center gap-2 py-2 px-2"
                data-bs-toggle="dropdown"
                aria-expanded="false">

            <span class="account-avatar">

                {{ mb_strtoupper(
                    mb_substr(auth()->user()->name, 0, 1)
                ) }}

            </span>

            <span class="d-none d-md-inline">

                {{ auth()->user()->name }}

            </span>

        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>

                <span class="dropdown-item-text portal-muted small">

                    {{ auth()->user()->email }}

                </span>

            </li>

            <li><hr class="dropdown-divider"></li>

            @if(Route::has('profile.edit'))

                <li>

                    <a class="dropdown-item"
                       href="{{ route('profile.edit') }}">

                        <i class="bi bi-person-gear me-2"></i>

                        Profile Settings

                    </a>

                </li>

            @endif

            <li>

                <a class="dropdown-item"
                   href="{{ route('home') }}">

                    <i class="bi bi-house-door me-2"></i>

                    Public Website

                </a>

            </li>

            <li>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="dropdown-item text-danger">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </button>

                </form>

            </li>

        </ul>

    </div>

</header>