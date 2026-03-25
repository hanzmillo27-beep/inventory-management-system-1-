<?php ?>

<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-person-circle me-1"></i>
                Welcome back, <strong class="text-dark"><?= htmlspecialchars($username) ?></strong>!
            </p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            <?= date('F d, Y') ?>
        </div>
    </div>
</div>

<!-- Stats Cards Row 1 -->
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary p-3 flex-shrink-0">
                        <i class="bi bi-box-seam fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Products</div>
                        <div class="fs-3 fw-bold text-primary mb-0"><?= $total_products ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-<?= $low_stock_items > 0 ? 'danger' : 'warning' ?> p-3 flex-shrink-0">
                        <i class="bi bi-exclamation-triangle fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Low Stock</div>
                        <div class="fs-3 fw-bold text-<?= $low_stock_items > 0 ? 'danger' : 'warning' ?> mb-0">
                            <?= $low_stock_items ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success p-3 flex-shrink-0">
                        <i class="bi bi-cash-stack fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Stock Value</div>
                        <div class="fs-4 fw-bold text-success mb-0 text-truncate">₱<?= $total_stock_value ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger p-3 flex-shrink-0">
                        <i class="bi bi-x-circle fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Out of Stock</div>
                        <div class="fs-3 fw-bold text-danger mb-0"><?= $out_of_stock ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Stats Cards Row 2 -->
<div class="row g-3 mb-4">
    
    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info p-3 flex-shrink-0">
                        <i class="bi bi-tags fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Categories</div>
                        <div class="fs-3 fw-bold text-info mb-0"><?= $total_categories ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-4">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-secondary p-3 flex-shrink-0">
                        <i class="bi bi-truck fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Suppliers</div>
                        <div class="fs-3 fw-bold text-secondary mb-0"><?= $total_suppliers ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 h-100 hover-lift">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 flex-shrink-0" style="background-color: #7c3aed;">
                        <i class="bi bi-person-badge fs-4 text-white"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-muted small text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Your Role</div>
                        <div class="fs-5 fw-bold text-capitalize mb-0" style="color: #7c3aed;"><?= htmlspecialchars($user_role) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Quick Actions -->
<?php if (in_array($user_role, ['admin'])): ?>
<div class="fab-container">
    <div class="fab fab-main" onclick="toggleFab()">
        <i class="bi bi-lightning-fill"></i>
    </div>

    <div class="fab-options" id="fabMenu">
        <a href="<?= BASE_URL ?>Products/add" class="fab-item btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            <span>Add Product</span>
        </a>

        <a href="<?= BASE_URL ?>StockMovement/add" class="fab-item btn btn-success">
            <i class="bi bi-arrow-down-circle"></i>
            <span>Stock IN</span>
        </a>

        <a href="<?= BASE_URL ?>Category/add" class="fab-item btn btn-info">
            <i class="bi bi-tag"></i>
            <span>Add Category</span>
        </a>

        <a href="<?= BASE_URL ?>Supplier/add" class="fab-item btn btn-secondary">
            <i class="bi bi-truck"></i>
            <span>Add Supplier</span>
        </a>

        <a href="<?= BASE_URL ?>Auth/logout"  class="fab-item btn btn-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Log Out</span>
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Bottom Row -->
<div class="row g-3 g-md-4">

    <!-- Low Stock List -->
    <div class="col-lg-5 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
                <span class="fw-semibold">Low Stock Alert</span>
                <?php if (!empty($low_stock_list)): ?>
                    <span class="badge bg-danger rounded-pill ms-auto"><?= count($low_stock_list) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($low_stock_list)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle-fill fs-1 d-block mb-3 text-success"></i>
                        <p class="text-muted mb-0">All stocks are sufficient</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Product</th>
                                    <th class="text-center">Stock</th>
                                    <th class="pe-3">Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock_list as $item): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($item->product_name) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-<?= $item->stock_quantity == 0 ? 'danger' : 'warning text-dark' ?> px-3">
                                            <?= $item->stock_quantity ?>
                                        </span>
                                    </td>
                                    <td class="pe-3">
                                        <span class="text-muted small"><?= htmlspecialchars($item->unit) ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <a href="<?= BASE_URL ?>Products/index" class="btn btn-sm btn-outline-primary">
                            View All Products <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-7 col-xl-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3">
                <i class="bi bi-clock-history text-primary fs-5"></i>
                <span class="fw-semibold">Recent Stock Activity</span>
                <span class="badge bg-primary rounded-pill ms-auto">Latest</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recent_activity)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                        <p class="text-muted mb-0">No recent activity yet</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Product</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Qty</th>
                                    <th class="d-none d-md-table-cell">By</th>
                                    <th class="pe-3">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_activity as $activity): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($activity->product_name) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $badge = match($activity->movement_type) {
                                                'IN'         => 'success',
                                                'OUT'        => 'danger',
                                                'ADJUSTMENT' => 'warning',
                                                default      => 'secondary'
                                            };
                                        ?>
                                        <span class="badge rounded-pill bg-<?= $badge ?> px-3">
                                            <i class="bi bi-<?= $activity->movement_type === 'IN' ? 'arrow-down' : ($activity->movement_type === 'OUT' ? 'arrow-up' : 'arrow-left-right') ?> me-1"></i>
                                            <?= $activity->movement_type ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold"><?= $activity->quantity ?></span>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="text-muted small">
                                            <i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($activity->username) ?>
                                        </span>
                                    </td>
                                    <td class="pe-3">
                                        <span class="text-muted small">
                                            <i class="bi bi-calendar3 me-1"></i><?= date('M d, Y', strtotime($activity->created_at)) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <a href="<?= BASE_URL ?>StockMovement/index" class="btn btn-sm btn-outline-primary">
                            View All Movements <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
function toggleFab() {
    document.querySelector('.fab-container').classList.toggle('active');
}

// Optional: close when clicking outside
document.addEventListener('click', function(e) {
    const fab = document.querySelector('.fab-container');
    if (!fab.contains(e.target)) {
        fab.classList.remove('active');
    }
});
</script>