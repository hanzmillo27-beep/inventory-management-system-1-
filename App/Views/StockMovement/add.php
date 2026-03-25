<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Add Stock Movement</h4>
        <small class="text-muted">Record a manual stock change</small>
    </div>
    <a href="<?= BASE_URL ?>StockMovement/index" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Select Product --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p->product_id ?>" <?= ($old['product_id'] ?? '') == $p->product_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p->product_name) ?> (Stock: <?= $p->stock_quantity ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Movement Type <span class="text-danger">*</span></label>
                        <select name="movement_type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="IN"         <?= ($old['movement_type'] ?? '') === 'IN'         ? 'selected' : '' ?>>IN — Add Stock</option>
                            <option value="OUT"        <?= ($old['movement_type'] ?? '') === 'OUT'        ? 'selected' : '' ?>>OUT — Remove Stock</option>
                            <option value="ADJUSTMENT" <?= ($old['movement_type'] ?? '') === 'ADJUSTMENT' ? 'selected' : '' ?>>ADJUSTMENT — Set Exact Quantity</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control"
                               value="<?= htmlspecialchars($old['quantity'] ?? '') ?>" min="1" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($old['notes'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Save Movement
                        </button>
                        <a href="<?= BASE_URL ?>StockMovement/index" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>