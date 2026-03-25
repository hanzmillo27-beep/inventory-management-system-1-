<?php // App/Views/Products/index.php ?>

<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-box-seam text-primary me-2"></i>Product Inventory
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-list-check me-1"></i>
                Manage and track your product inventory
            </p>
        </div>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <div>
            <a href="<?= BASE_URL ?>Products/add" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Add Product
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Search & Category Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="<?= BASE_URL ?>Products/index">
            <div class="row g-3">
                <div class="col-12 col-md-8 col-lg-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" name="search" class="form-control border-start-0 ps-0"
                               placeholder="Search products by name..."
                               value="<?= htmlspecialchars($search ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> Search
                        </button>
                        <?php if (!empty($search) || !empty($categoryId)): ?>
                            <a href="<?= BASE_URL ?>Products/index" class="btn btn-outline-secondary" title="Clear">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>

        <!-- Category Pills (Quick Filter) -->
        <?php if (!empty($categories)): ?>
        <div class="mt-3 pt-3 border-top">
            <small class="text-muted d-block mb-2"><i class="bi bi-tags-fill me-1"></i>Filter by Category:</small>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= BASE_URL ?>Products/index" 
                   class="badge <?= empty($categoryId) ? 'bg-primary' : 'bg-light text-dark border' ?> text-decoration-none py-2 px-3">
                    <i class="bi bi-grid-fill me-1"></i>All
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>Products/index?category_id=<?= $cat->category_id ?>" 
                       class="badge <?= ($categoryId ?? '') == $cat->category_id ? 'bg-primary' : 'bg-light text-dark border' ?> text-decoration-none py-2 px-3">
                        <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($cat->category_name) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Products Display -->
<?php if (empty($products)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body empty-state">
            <i class="bi bi-inbox text-muted d-block"></i>
            <h5 class="text-muted mb-2">No products found</h5>
            <p class="text-muted mb-3">Start by adding your first product to the inventory</p>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="<?= BASE_URL ?>Products/add" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Add Product
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Desktop Table View -->
    <div class="card shadow-sm border-0 d-none d-lg-block">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th style="width: 70px;">Image</th>
                        <th>Product Name</th>
                        <th style="width: 140px;">Category</th>
                        <th style="width: 150px;">Supplier</th>
                        <th class="text-center" style="width: 80px;">Stock</th>
                        <th style="width: 70px;">Unit</th>
                        <th class="text-end" style="width: 120px;">Price</th>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <th class="text-center" style="width: 120px;">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $product): ?>
                    <tr>
                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                        <td>
                            <?php if (!empty($product->product_image)): ?>
                                <img src="<?= BASE_URL ?>uploads/products/<?= htmlspecialchars($product->product_image) ?>"
                                    alt="<?= htmlspecialchars($product->product_name) ?>"
                                    class="rounded shadow-sm"
                                    style="width: 50px; height: 50px; object-fit: cover;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="rounded shadow-sm bg-light d-none align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            <?php else: ?>
                                <div class="rounded shadow-sm bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?= htmlspecialchars($product->product_name) ?></div>
                            <?php if (!empty($product->description)): ?>
                                <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                    <?= htmlspecialchars($product->description) ?>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($product->category_name ?? 'Uncategorized') ?>
                            </span>
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-truck me-1"></i><?= htmlspecialchars($product->supplier_name ?? '—') ?>
                        </td>
                        <td class="text-center">
                            <?php
                                $badge = 'success';
                                $icon = 'check-circle-fill';
                                if ($product->stock_quantity == 0) {
                                    $badge = 'danger';
                                    $icon = 'x-circle-fill';
                                } elseif ($product->stock_quantity <= $product->reorder_level) {
                                    $badge = 'warning';
                                    $icon = 'exclamation-triangle-fill';
                                }
                            ?>
                            <span class="badge bg-<?= $badge ?> <?= $badge === 'warning' ? 'text-dark' : '' ?>">
                                <i class="bi bi-<?= $icon ?> me-1"></i><?= $product->stock_quantity ?>
                            </span>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($product->unit) ?></td>
                        <td class="text-end fw-bold text-success">₱<?= number_format($product->price, 2) ?></td>
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>Products/edit/<?= $product->product_id ?>"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" title="Delete"
                                        onclick="confirmDelete(<?= $product->product_id ?>, '<?= htmlspecialchars($product->product_name) ?>')">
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
    </div>

    <!-- Mobile/Tablet Card View -->
    <div class="d-lg-none">
        <?php foreach ($products as $i => $product): ?>
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-auto">
                        <?php if (!empty($product->product_image)): ?>
                            <img src="<?= BASE_URL ?>uploads/products/<?= htmlspecialchars($product->product_image) ?>"
                                alt="<?= htmlspecialchars($product->product_name) ?>"
                                class="rounded shadow-sm"
                                style="width: 80px; height: 80px; object-fit: cover;"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="rounded shadow-sm bg-light d-none align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-image text-muted fs-3"></i>
                            </div>
                        <?php else: ?>
                            <div class="rounded shadow-sm bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-image text-muted fs-3"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col">
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($product->product_name) ?></h6>
                        <?php if (!empty($product->description)): ?>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($product->description) ?></p>
                        <?php endif; ?>
                        
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($product->category_name ?? 'Uncategorized') ?>
                            </span>
                            <?php
                                $badge = 'success';
                                $icon = 'check-circle-fill';
                                if ($product->stock_quantity == 0) {
                                    $badge = 'danger';
                                    $icon = 'x-circle-fill';
                                } elseif ($product->stock_quantity <= $product->reorder_level) {
                                    $badge = 'warning';
                                    $icon = 'exclamation-triangle-fill';
                                }
                            ?>
                            <span class="badge bg-<?= $badge ?> <?= $badge === 'warning' ? 'text-dark' : '' ?>">
                                <i class="bi bi-<?= $icon ?> me-1"></i><?= $product->stock_quantity ?> <?= htmlspecialchars($product->unit) ?>
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block"><i class="bi bi-truck me-1"></i><?= htmlspecialchars($product->supplier_name ?? '—') ?></small>
                                <span class="fw-bold text-success fs-5">₱<?= number_format($product->price, 2) ?></span>
                            </div>
                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>Products/edit/<?= $product->product_id ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDelete(<?= $product->product_id ?>, '<?= htmlspecialchars($product->product_name) ?>')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Delete Product
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteProductName"></strong>?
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
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('confirmDeleteBtn').href = '<?= BASE_URL ?>Products/delete/' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
