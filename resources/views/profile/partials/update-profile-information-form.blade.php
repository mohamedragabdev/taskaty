<section>
    <header class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Profile Information</h4>
        <p class="text-muted small mb-0">Update your account's profile information and email address.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="d-flex flex-column gap-3">
        @csrf
        @method('patch')
        <div>
            <label for="name" class="form-label fw-semibold small text-secondary">Name</label>
            <input id="name" name="name" type="text" class="form-control px-3"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @if ($errors->get('name'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first('name') }}</div>
            @endif
        </div>

        <div>
            <label for="email" class="form-label fw-semibold small text-secondary">Email Address</label>
            <input id="email" name="email" type="email" class="form-control px-3"
                value="{{ old('email', $user->email) }}" required autocomplete="username">
            @if ($errors->get('email'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first('email') }}</div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-light rounded-3 border">
                    <p class="small text-dark mb-2">Your email address is unverified.</p>
                    <button form="send-verification" class="btn btn-sm btn-link text-decoration-underline p-0 small">
                        Click here to re-send the verification email.
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <div class="text-success small fw-medium mt-2"><i class="bi bi-check-circle-fill me-1"></i> A
                            new verification link has been sent to your email address.</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-2">
            <button type="submit" class="btn btn-gradient rounded-pill px-4 py-2 fw-semibold">Save Changes</button>
            @if (session('status') === 'profile-updated')
                <span class="text-success small fw-medium animate-fade"><i class="bi bi-check-lg me-1"></i> Saved
                    successfully.</span>
            @endif
        </div>
    </form>
</section>
