<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-tags text-primary me-2"></i>Categories
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-list-check me-1"></i>
                Organize products into categories
            </p>
        </div>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <div>
            <a href="<?= BASE_URL ?>Category/add" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Add Category
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (empty($categories)): ?>
            <div class="empty-state">
                <i class="bi bi-tags text-muted d-block"></i>
                <h5 class="text-muted mb-2">No categories found</h5>
                <p class="text-muted mb-3">Start by adding your first category</p>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="<?= BASE_URL ?>Category/add" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Add Category
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th>Category Name</th>
                        <th class="d-none d-md-table-cell">Description</th>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <th class="text-center" style="width: 120px;">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $i => $cat): ?>
                    <tr>
                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                        <td class="fw-semibold">
                            <i class="bi bi-tag-fill text-primary me-2"></i>
                            <?= htmlspecialchars($cat->category_name) ?>
                        </td>
                        <td class="text-muted small d-none d-md-table-cell"><?= htmlspecialchars($cat->description ?: '—') ?></td>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>Category/edit/<?= $cat->category_id ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDelete(<?= $cat->category_id ?>, '<?= htmlspecialchars($cat->category_name) ?>')">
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
        <?php endif; ?>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Delete Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteName"></strong>?
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i> This action cannot be undone.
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
    document.getElementById('confirmDeleteBtn').href = '<?= BASE_URL ?>Category/delete/' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
