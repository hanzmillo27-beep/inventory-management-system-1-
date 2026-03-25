<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Stock Movement Details</h4>
        <small class="text-muted">Movement #<?= $movement->movement_id ?></small>
    </div>
    <a href="<?= BASE_URL ?>StockMovement/index" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <tbody>
                        <tr>
                            <th class="ps-4 text-muted" style="width:40%;">Movement ID</th>
                            <td class="fw-semibold">#<?= $movement->movement_id ?></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Product</th>
                            <td class="fw-semibold"><?= htmlspecialchars($movement->product_name) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Type</th>
                            <td>
                                <?php
                                    $badge = match($movement->movement_type) {
                                        'IN'         => 'success',
                                        'OUT'        => 'danger',
                                        'ADJUSTMENT' => 'warning text-dark',
                                        default      => 'secondary'
                                    };
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= $movement->movement_type ?></span>
                            </td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Quantity</th>
                            <td><?= $movement->quantity ?></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Notes</th>
                            <td><?= htmlspecialchars($movement->notes ?: '—') ?></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Recorded By</th>
                            <td><?= htmlspecialchars($movement->username) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-4 text-muted">Date</th>
                            <td><?= date('F d, Y h:i A', strtotime($movement->created_at)) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>