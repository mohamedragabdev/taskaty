<section>
    <header class="mb-4">
        <h4 class="fw-bold text-danger mb-1">Delete Account</h4>
        <p class="text-muted small mb-0">Once your account is deleted, all of its resources and data will be permanently
            deleted.</p>
    </header>

    <button type="button" class="btn btn-danger-custom rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal"
        data-bs-target="#confirmUserDeletionModal">
        <i class="bi bi-trash3 me-2"></i> Delete Account
    </button>

    <!-- Bootstrap 5 Modal Framework Replacement -->
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-0 px-4 pt-4">
                        <h5 class="fw-bold text-dark mb-0">Are you sure you want to delete your account?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <p class="text-muted small lh-base mb-4">
                            Once your account is deleted, all of its resources and data will be permanently deleted.
                            Please enter your password to confirm you would like to permanently delete your account.
                        </p>

                        <div>
                            <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                            <input id="password" name="password" type="password" class="form-control px-3"
                                placeholder="Enter account password" required>
                            @if ($errors->userDeletion->get('password'))
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger-custom rounded-pill px-4 fw-semibold">
                            Confirm Permanent Deletion
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
