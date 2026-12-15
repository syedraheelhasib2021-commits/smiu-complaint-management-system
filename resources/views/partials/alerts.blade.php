@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show"
         role="alert">

        <i class="bi bi-check-circle-fill me-2"></i>

        {{ session('success') }}

        <button class="btn-close"
                type="button"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <i class="bi bi-exclamation-circle-fill me-2"></i>

        {{ session('error') }}

        <button class="btn-close"
                type="button"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <strong>

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            Please check the following:

        </strong>

        <ul class="mt-2 mb-0">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

        <button class="btn-close"
                type="button"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>

@endif