<?php // App/Views/Profile/changePassword.php 

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Change Password</h4>
        <small class="text-muted">Update your account password</small>
    </div>
    <a href="<?= BASE_URL ?>Profile" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="_csrf_token"
                           value="<?= htmlspecialchars($csrfToken ?? '') ?>">

                    <!-- Current Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="current_password"
                                   id="currentPass" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePass('currentPass', 'eyeCurrent')">
                                <i class="bi bi-eye" id="eyeCurrent"></i>
                            </button>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="new_password"
                                   id="newPass" class="form-control"
                                   required>
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePass('newPass', 'eyeNew')">
                                <i class="bi bi-eye" id="eyeNew"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimum 8 characters.</div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" name="confirm_password"
                                   id="confirmPass" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePass('confirmPass', 'eyeConfirm')">
                                <i class="bi bi-eye" id="eyeConfirm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-lock-fill me-1"></i> Update Password
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
}

</script>