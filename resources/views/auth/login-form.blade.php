<div class="row justify-content-center">

    <div class="col-12 col-sm-10 col-md-7 col-lg-5">

        <div class="auth-card">

            <div class="text-center mb-4">

                <span class="auth-icon mb-3">
                    <i class="bi {{ $icon }}"></i>
                </span>

                <h1 class="h3 fw-bold">
                    {{ $heading }}
                </h1>

                <p class="portal-muted mb-0">
                    {{ $description }}
                </p>

            </div>

            <form method="POST"
                  action="{{ $action }}">

                @csrf

                <div class="mb-3">

                    <label for="email"
                           class="form-label">
                        Email address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control
                               @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        maxlength="255"
                        required
                        autofocus>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-4">

                    <label for="password"
                           class="form-label">
                        Password
                    </label>

                    <div class="input-group">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control
                                   @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="togglePassword"
                            aria-label="Show password">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit"
                        class="btn btn-portal w-100">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Sign In

                </button>

            </form>

            <hr class="my-4">

            @if($portal === 'student')

                <p class="text-center portal-muted small mb-2">

                    New student?

                    <a href="{{ route('student.register') }}">
                        Create an account
                    </a>

                </p>

                <div class="text-center small">
                    <a href="{{ route('admin.login') }}">
                        Administrator Login
                    </a>
                </div>

            @else

                <p class="text-center portal-muted small mb-2">
                    Authorized administrators only.
                </p>

                <div class="text-center small">
                    <a href="{{ route('student.login') }}">
                        Return to Student Login
                    </a>
                </div>

            @endif

        </div>

    </div>

</div>

@push('scripts')

<script>
    const passwordInput = document.getElementById('password');

    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        toggleButton.setAttribute(
            'aria-label',
            isHidden ? 'Hide password' : 'Show password'
        );

        toggleButton.querySelector('i').className =
            isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';

    });
</script>

@endpush