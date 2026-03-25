<?php // App/Views/Profile/index.php ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">My Profile</h4>
        <small class="text-muted">Manage your account information</small>
    </div>
</div>

<div class="row g-4">

    <!-- LEFT: Account Info Card -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 text-center p-4 h-100">

            <!-- Avatar Initials -->
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center bg-primary text-white fw-bold fs-2"
                 style="width:90px;height:90px;">
                <?= strtoupper(substr($user->username, 0, 1)) ?>
            </div>

            <h5 class="fw-bold mb-0"><?= htmlspecialchars($user->username) ?></h5>
            <p class="text-muted small mb-2"><?= htmlspecialchars($user->email) ?></p>

            <?php
                $badge = match(strtolower($user->role_name)) {
                    'admin'  => 'danger',
                    'staff'  => 'warning text-dark',
                    'viewer' => 'info',
                    default  => 'secondary'
                };
            ?>
            <span class="badge bg-<?= $badge ?> mb-3 p-2 ">
                <?= htmlspecialchars(strtoupper($user->role_name)) ?>
            </span>

            <?php if (!empty($user->full_name)): ?>
            <div class="text-start mb-2">
                <small class="text-muted d-block"><i class="bi bi-person-fill me-1"></i>Full Name</small>
                <span class="fw-semibold"><?= htmlspecialchars($user->full_name) ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($user->contact_number)): ?>
            <div class="text-start mb-2">
                <small class="text-muted d-block"><i class="bi bi-telephone-fill me-1"></i>Contact Number</small>
                <span class="fw-semibold"><?= htmlspecialchars($user->contact_number) ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($user->last_login)): ?>
            <div class="text-start mb-3">
                <small class="text-muted d-block"><i class="bi bi-clock-fill me-1"></i>Last Login</small>
                <span class="fw-semibold"><?= date('M d, Y h:i A', strtotime($user->last_login)) ?></span>
            </div>
            <?php endif; ?>

            <div class="text-muted small mb-4">
                <i class="bi bi-calendar3 me-1"></i>
                Member since <?= date('F Y', strtotime($user->created_at)) ?>
            </div>

            <a href="<?= BASE_URL ?>Profile/changePassword"
               class="btn btn-outline-primary btn-sm w-100">
                <i class="bi bi-lock-fill me-1"></i> Change Password
            </a>
        </div>
    </div>

    <!-- RIGHT: Edit Profile Form -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-person-fill me-1 text-primary"></i> Edit Profile
            </div>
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
                    <input type="hidden" name="update_profile" value="1">

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="username" class="form-control"
                               value="<?= htmlspecialchars($user->username) ?>"
                               required autofocus>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user->email) ?>"
                               required>
                    </div>

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Full Name
                        </label>
                        <input type="text" name="full_name" class="form-control"
                               value="<?= htmlspecialchars($user->full_name ?? '') ?>"
                               placeholder="Enter your full name">
                    </div>

                    <!-- Contact Number -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Contact Number
                        </label>
                        <input type="text" name="contact_number" class="form-control"
                               value="<?= htmlspecialchars($user->contact_number ?? '') ?>"
                               placeholder="e.g., 09123456789">
                    </div>

                    <!-- Role (read-only) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" class="form-control bg-light"
                               value="<?= htmlspecialchars($user->role_name) ?>"
                               readonly>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Role can only be changed by an Admin.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>