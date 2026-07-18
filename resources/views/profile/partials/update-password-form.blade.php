<section>
    <header class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Update Password</h4>
        <p class="text-muted small mb-0">Ensure your account is using a long, random password to stay secure.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="d-flex flex-column gap-3">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="form-label fw-semibold small text-secondary">Current
                Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control px-3"
                autocomplete="current-password">
            @if ($errors->updatePassword->get('current_password'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="form-label fw-semibold small text-secondary">New
                Password</label>
            <input id="update_password_password" name="password" type="password" class="form-control px-3"
                autocomplete="new-password">
            @if ($errors->updatePassword->get('password'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation"
                class="form-label fw-semibold small text-secondary">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="form-control px-3" autocomplete="new-password">
            @if ($errors->updatePassword->get('password_confirmation'))
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-2">
            <button type="submit" class="btn btn-gradient rounded-pill px-4 py-2 fw-semibold">Update Password</button>
            @if (session('status') === 'password-updated')
                <span class="text-success small fw-medium"><i class="bi bi-check-lg me-1"></i> Saved
                    successfully.</span>
            @endif
        </div>
    </form>
</section>
