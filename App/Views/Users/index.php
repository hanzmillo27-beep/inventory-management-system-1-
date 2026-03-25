<?php // App/Views/Users/index.php - COMPLETE VERSION ?>

<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-people text-primary me-2"></i>User Management
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-shield-check me-1"></i>
                <?= count($pendingUsers ?? []) ?> pending | <?= count($users ?? []) ?> verified
            </p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>Users/add" class="btn btn-primary">
                <i class="bi bi-person-plus-fill me-2"></i>Add User
            </a>
        </div>
    </div>
</div>

<!-- PENDING VERIFICATION SECTION -->
<?php if (!empty($pendingUsers)): ?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-warning bg-opacity-10 border-warning">
        <h6 class="mb-0 fw-bold text-warning">
            <i class="bi bi-clock-history me-2"></i>
            Pending Verification (<?= count($pendingUsers) ?>)
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-warning">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th style="width: 100px;">Role</th>
                    <th style="width: 120px;">Expires</th>
                    <th style="width: 150px;" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingUsers as $i => $pending): ?>
                <tr>
                    <td class="fw-semibold"><?= $i + 1 ?></td>
                    <td>
                        <i class="bi bi-hourglass-split text-warning me-2"></i>
                        <?= htmlspecialchars($pending->username) ?>
                    </td>
                    <td class="small"><?= htmlspecialchars($pending->email) ?></td>
                    <td>
                        <span class="badge bg-outline-warning text-warning">
                            <?= htmlspecialchars($pending->role_name ?? 'N/A') ?>
                        </span>
                    </td>
                    <td>
                        <?php $isExpired = strtotime($pending->token_expires) < time(); ?>
                        <span class="badge <?= $isExpired ? 'bg-danger' : 'bg-warning' ?>">
                            <i class="bi bi-<?= $isExpired ? 'x-circle' : 'clock' ?>-fill me-1"></i>
                            <?= date('M d, H:i', strtotime($pending->token_expires)) ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="<?= BASE_URL ?>index.php?url=Users/resend&token=<?= urlencode($pending->verification_token) ?>"
                               class="btn btn-outline-warning" title="Resend Email">
                                <i class="bi bi-envelope"></i>
                            </a>
                            <a href="<?= BASE_URL ?>index.php?url=Users/adminVerify&token=<?= urlencode($pending->verification_token) ?>"
                               class="btn btn-outline-success" title="Verify Now"
                               onclick="return confirm('Verify <?= htmlspecialchars($pending->username) ?>?')">
                                <i class="bi bi-check-circle"></i>
                            </a>
                            <a href="<?= BASE_URL ?>index.php?url=Users/deletePending/<?= $pending->id ?>"
                               class="btn btn-outline-danger" title="Delete"
                               onclick="return confirm('Delete pending user <?= htmlspecialchars($pending->username) ?>?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info mb-4">
    <i class="bi bi-check-circle me-2"></i>
    No pending verifications. All users verified!
</div>
<?php endif; ?>

<!-- VERIFIED USERS TABLE (COMPLETE) -->
<div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            Verified Users (<?= count($users ?? []) ?>)
        </h6>
        <span class="badge bg-success fs-6"><?= count($users ?? []) ?> Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th class="text-center" style="width: 50px;">#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th class="text-center" style="width: 100px;">Role</th>
                    <th class="text-center" style="width: 100px;">Status</th>
                    <th style="width: 120px;">Created</th>
                    <th class="text-center" style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                            <p class="mb-0">No verified users yet</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $i => $user): ?>
                    <tr>
                        <td class="text-center text-muted fw-semibold"><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle fs-5 text-primary me-2"></i>
                                <span class="fw-semibold"><?= htmlspecialchars($user->username) ?></span>
                            </div>
                        </td>
                        <td class="small text-muted"><?= htmlspecialchars($user->email) ?></td>
                        <td class="text-center">
                            <?php
                                $badgeClass = match(strtolower($user->role_name ?? '')) {
                                    'admin'  => 'danger',
                                    'manager'=> 'warning', 
                                    'staff'  => 'info',
                                    'viewer' => 'secondary',
                                    default  => 'light'
                                };
                            ?>
                            <span class="badge bg-<?= $badgeClass ?>"><?= htmlspecialchars($user->role_name) ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $user->is_active ? 'bg-success' : 'bg-secondary' ?>">
                                <i class="bi <?= $user->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> me-1"></i>
                                <?= $user->is_active ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= date('M j, Y', strtotime($user->created_at)) ?></td>
                        <td class="text-center">
                            <?php if ((int)$user->user_id !== (int)$_SESSION['user_id']): ?>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= BASE_URL ?>Users/edit/<?= $user->user_id ?>"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-outline-warning" title="Reset Password"
                                            onclick="resetPassword(<?= $user->user_id ?>, '<?= addslashes($user->username) ?>')">
                                        <i class="bi bi-key"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>Users/delete/<?= $user->user_id ?>"
                                       class="btn btn-outline-danger" title="Delete"
                                       onclick="return confirm('Delete <?= addslashes($user->username) ?>?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            <?php else: ?>
                                <span class="badge bg-light text-dark border">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Modal (Existing) -->
<div class="modal fade" id="deleteModal" tabindex="-1"> <!-- Your existing modals --> </div>

<!-- Reset Password Modal (Existing) -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1"> <!-- Your existing modals --> </div>

<!-- Temp Password Modal (Existing) -->
<div class="modal fade" id="tempPasswordModal" tabindex="-1"> <!-- Your existing modals --> </div>

<!-- Pending Delete Modal (NEW - Add your existing modal code here) -->
<div class="modal fade" id="pendingDeleteModal" tabindex="-1">
    <!-- Your existing pending delete modal code -->
</div>

<script>
// Your existing JavaScript + NEW pending delete
function confirmPendingDelete(id, username) {
    if (confirm(`Delete pending user "${username}"?`)) {
        window.location.href = `<?= BASE_URL ?>index.php?url=Users/deletePending/${id}`;
    }
}

// Your existing functions...
</script>