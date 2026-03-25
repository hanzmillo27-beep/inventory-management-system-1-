<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="bi bi-arrow-left-right text-primary me-2"></i>Stock Movements
            </h4>
            <p class="text-muted mb-0 small">
                <i class="bi bi-clock-history me-1"></i>
                Track all inventory changes and transactions
            </p>
        </div>
        <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'staff'])): ?>
        <div>
            <a href="<?= BASE_URL ?>StockMovement/add" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Add Movement
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="<?= BASE_URL ?>StockMovement/index">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <select name="product_id" class="form-select">
                        <option value="">All Products</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p->product_id ?>" <?= ($product_id ?? '') == $p->product_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p->product_name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="IN" <?= ($type ?? '') === 'IN' ? 'selected' : '' ?>>IN</option>
                        <option value="OUT" <?= ($type ?? '') === 'OUT' ? 'selected' : '' ?>>OUT</option>
                        <option value="ADJUSTMENT" <?= ($type ?? '') === 'ADJUSTMENT' ? 'selected' : '' ?>>ADJUSTMENT</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="<?= BASE_URL ?>StockMovement/index" class="btn btn-outline-secondary" title="Clear">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (empty($movements)): ?>
            <div class="empty-state">
                <i class="bi bi-arrow-left-right text-muted d-block"></i>
                <h5 class="text-muted mb-2">No stock movements found</h5>
                <p class="text-muted mb-0">Stock movements will appear here</p>
            </div>
        <?php else: ?>
        <!-- Desktop View -->
        <div class="table-responsive d-none d-lg-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th>Product</th>
                        <th class="text-center" style="width: 100px;">Type</th>
                        <th class="text-center" style="width: 80px;">Quantity</th>
                        <th>Notes</th>
                        <th style="width: 120px;">By</th>
                        <th style="width: 150px;">Date</th>
                        <th class="text-center" style="width: 80px;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movements as $i => $m): ?>
                    <tr>
                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                        <td class="fw-semibold small"><?= htmlspecialchars($m->product_name) ?></td>
                        <td class="text-center">
                            <?php
                                $badge = match($m->movement_type) {
                                    'IN'         => 'success',
                                    'OUT'        => 'danger',
                                    'ADJUSTMENT' => 'warning text-dark',
                                    default      => 'secondary'
                                };
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= $m->movement_type ?></span>
                        </td>
                        <td class="text-center fw-semibold"><?= $m->quantity ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($m->notes ?: '—') ?></td>
                        <td class="small"><?= htmlspecialchars($m->username) ?></td>
                        <td class="small text-muted"><?= date('M d, Y h:i A', strtotime($m->created_at)) ?></td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>StockMovement/view/<?= $m->movement_id ?>" 
                               class="btn btn-sm btn-outline-secondary" title="View Details">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile/Tablet Card View -->
        <div class="d-lg-none p-3">
            <?php foreach ($movements as $i => $m): ?>
            <div class="card border mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($m->product_name) ?></h6>
                        <a href="<?= BASE_URL ?>StockMovement/view/<?= $m->movement_id ?>" 
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye-fill"></i>
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <?php
                            $badge = match($m->movement_type) {
                                'IN'         => 'success',
                                'OUT'        => 'danger',
                                'ADJUSTMENT' => 'warning text-dark',
                                default      => 'secondary'
                            };
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= $m->movement_type ?></span>
                        <span class="badge bg-light text-dark">Qty: <?= $m->quantity ?></span>
                    </div>
                    <?php if ($m->notes): ?>
                        <p class="small text-muted mb-2"><i class="bi bi-chat-left-text me-1"></i><?= htmlspecialchars($m->notes) ?></p>
                    <?php endif; ?>
                    <div class="small text-muted">
                        <i class="bi bi-person me-1"></i><?= htmlspecialchars($m->username) ?> • 
                        <i class="bi bi-clock ms-2 me-1"></i><?= date('M d, Y h:i A', strtotime($m->created_at)) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
