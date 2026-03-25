<?php
$uri = $_SERVER['REQUEST_URI'] ?? '';
?>

<nav class="d-flex flex-column h-100">
    <div class="flex-grow-1 overflow-auto">
        <!-- Main Menu -->
        <div class="px-3 pt-4 pb-2">
            <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">Main Menu</small>
        </div>

        <a href="<?= BASE_URL ?>Dashboard/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Dashboard') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-speedometer2 fs-5"></i>
            <span class="fw-medium">Dashboard</span>
        </a>

        <a href="<?= BASE_URL ?>Products/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Products') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-box-seam fs-5"></i>
            <span class="fw-medium">Products</span>
        </a>

        <a href="<?= BASE_URL ?>StockMovement/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'StockMovement') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-arrow-left-right fs-5"></i>
            <span class="fw-medium">Stock Movements</span>
        </a>


        <a href="<?= BASE_URL ?>Category/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Category') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-tags fs-5"></i>
            <span class="fw-medium">Categories</span>
        </a>

        <a href="<?= BASE_URL ?>Supplier/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Supplier') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-truck fs-5"></i>
            <span class="fw-medium">Suppliers</span>
        </a>

        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="<?= BASE_URL ?>Users/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Users') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-people fs-5"></i>
            <span class="fw-medium">Users</span>
        </a>
        <?php endif; ?>

        <!-- Account -->
        <div class="px-3 pt-4 pb-2">
            <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 1px;">Account</small>
        </div>

        <a href="<?= BASE_URL ?>Profile/index"
           class="text-decoration-none text-white px-3 py-3 d-flex align-items-center gap-3 border-start border-3 <?= strpos($uri, 'Profile') !== false ? 'bg-primary bg-opacity-25 border-primary' : 'border-transparent' ?>"
           data-bs-dismiss="offcanvas">
            <i class="bi bi-person-circle fs-5"></i>
            <span class="fw-medium">My Profile</span>
        </a>
    </div>

    <!-- Mobile only: User info at bottom -->
    <div class="d-lg-none mt-auto border-top border-secondary p-3">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill text-white"></i>
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="text-white fw-semibold text-truncate small">
                    <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
                </div>
                <span class="badge bg-secondary" style="font-size: 0.7rem;">
                    <?= htmlspecialchars($_SESSION['role'] ?? '') ?>
                </span>
            </div>
        </div>
        <a href="<?= BASE_URL ?>Auth/logout" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
    </div>
</nav>