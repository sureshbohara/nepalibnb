<div class="card shadow-sm border-0 p-4">
    <h4 class="mb-4">
        <i class="fas fa-key me-2 text-primary" aria-hidden="true"></i> Change Password
    </h4>

    <form method="POST" id="changePassword">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label for="current_password" class="form-label fw-semibold">Current Password</label>
                <input id="current_password" name="current_password" type="password"
                       class="form-control @error('current_password') is-invalid @enderror"
                       placeholder="Enter your current password" required>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="new_password" class="form-label fw-semibold">New Password</label>
                <input id="new_password" name="new_password" type="password"
                       class="form-control @error('new_password') is-invalid @enderror"
                       placeholder="Enter a new password" required>
                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="new_password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                <input id="new_password_confirmation" name="new_password_confirmation" type="password"
                       class="form-control @error('new_password_confirmation') is-invalid @enderror"
                       placeholder="Re-enter new password" required>
                @error('new_password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <button type="submit" class="btn app-btn d-flex align-items-center">
                    <i class="fa fa-save me-2"></i> Update Password
                </button>
            </div>
        </div>
    </form>
</div>
