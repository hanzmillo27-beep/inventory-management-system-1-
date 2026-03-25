<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-truck text-primary me-2"></i>Suppliers
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-list-check me-1"></i>
                Manage your supplier information
            </p>
        </div>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <div>
            <a href="<?= BASE_URL ?>Supplier/add" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Add Supplier
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (empty($suppliers)): ?>
            <div class="empty-state">
                <i class="bi bi-truck text-muted d-block"></i>
                <h5 class="text-muted mb-2">No suppliers found</h5>
                <p class="text-muted mb-3">Start by adding your first supplier</p>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="<?= BASE_URL ?>Supplier/add" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Add Supplier
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <!-- Desktop View -->
        <div class="table-responsive d-none d-lg-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th>Supplier Name</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <th class="text-center" style="width: 120px;">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $i => $sup): ?>
                    <tr>
                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                        <td class="fw-semibold">
                            <i class="bi bi-building text-primary me-2"></i>
                            <?= htmlspecialchars($sup->supplier_name) ?>
                        </td>
                        <td><?= htmlspecialchars($sup->contact_person ?: '—') ?></td>
                        <td class="small"><?= htmlspecialchars($sup->email ?: '—') ?></td>
                        <td class="small"><?= htmlspecialchars($sup->phone ?: '—') ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($sup->address ?: '—') ?></td>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>Supplier/edit/<?= $sup->supplier_id ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDelete(<?= $sup->supplier_id ?>, '<?= htmlspecialchars($sup->supplier_name) ?>')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile/Tablet Card View -->
        <div class="d-lg-none p-3">
            <?php foreach ($suppliers as $i => $sup): ?>
            <div class="card border mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-building text-primary me-2"></i>
                            <?= htmlspecialchars($sup->supplier_name) ?>
                        </h6>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <div class="btn-group" role="group">
                            <a href="<?= BASE_URL ?>Supplier/edit/<?= $sup->supplier_id ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="confirmDelete(<?= $sup->supplier_id ?>, '<?= htmlspecialchars($sup->supplier_name) ?>')">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($sup->contact_person): ?>
                        <p class="mb-1 small"><i class="bi bi-person me-2"></i><?= htmlspecialchars($sup->contact_person) ?></p>
                    <?php endif; ?>
                    <?php if ($sup->email): ?>
                        <p class="mb-1 small"><i class="bi bi-envelope me-2"></i><?= htmlspecialchars($sup->email) ?></p>
                    <?php endif; ?>
                    <?php if ($sup->phone): ?>
                        <p class="mb-1 small"><i class="bi bi-telephone me-2"></i><?= htmlspecialchars($sup->phone) ?></p>
                    <?php endif; ?>
                    <?php if ($sup->address): ?>
                        <p class="mb-0 small text-muted"><i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($sup->address) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Delete Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteName"></strong>?
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i> It may be linked to existing products or orders.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    <i class="bi bi-trash-fill me-1"></i> Delete
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('confirmDeleteBtn').href = '<?= BASE_URL ?>Supplier/delete/' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
