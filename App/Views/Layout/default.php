<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body class="bg-light">

<!-- ============================================================
    NAVBAR
============================================================ -->
<nav class="navbar navbar-dark bg-dark px-2 px-sm-3 py-2">
    <div class="d-flex align-items-center gap-2 flex-shrink-1" style="min-width: 0;">
        <!-- Hamburger — visible sa mobile lang -->
        <button class="navbar-toggler d-lg-none border-0 p-1"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#sidebarOffcanvas"
                aria-controls="sidebarOffcanvas">
            <span class="navbar-toggler-icon"></span>
        </button>

        <span class="navbar-brand fw-bold mb-0 fs-6 fs-sm-5 text-truncate">
            <i class="bi bi-boxes me-1 me-sm-2"></i><?= APP_NAME ?>
        </span>
    </div>

    <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
        <span class="text-white-50 small d-none d-md-inline">
            <i class="bi bi-person-fill me-1"></i>
            <strong class="text-white"><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong>
            <span class="badge bg-primary ms-2"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span>
        </span>
        <a href="<?= BASE_URL ?>Auth/logout" class="btn btn-outline-light btn-sm d-none d-md-inline">
            <i class="bi bi-box-arrow-right"></i>
            <span class="d-none d-sm-inline ms-1">Logout</span>
        </a>
    </div>
</nav>

<!-- ============================================================
     SIDEBAR — Desktop (visible lg+, hidden below lg)
============================================================ -->
<div class="d-flex" style="min-height: calc(100vh - 56px);">

    <div class="bg-dark text-white d-none d-lg-flex flex-column p-0 flex-shrink-0" style="width: 220px;">
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>

    <!-- ============================================================
         OFFCANVAS SIDEBAR — Mobile (hidden lg+)
    ============================================================ -->
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none"
         tabindex="-1"
         id="sidebarOffcanvas"
         aria-labelledby="sidebarOffcanvasLabel"
         style="width: 240px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <span class="fw-bold text-white" id="sidebarOffcanvasLabel">
                <i class="bi bi-boxes me-2"></i><?= APP_NAME ?>
            </span>
            <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <?php include __DIR__ . '/sidebar.php'; ?>
        </div>
    </div>

    <!-- ============================================================
         MAIN CONTENT
    ============================================================ -->
    <div class="flex-grow-1 p-3 p-md-4" style="min-width: 0;">

        <!-- Flash Messages -->
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <?= $content ?>

    </div>
</div>

<script src="<?= BASE_URL ?>bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
// CSRF Auto-Injection
(function() {
    const CSRF_TOKEN = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>';
    if (!CSRF_TOKEN) return;
    document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(function(form) {
        if (form.querySelector('input[name="_csrf_token"]')) return;
        var input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = '_csrf_token';
        input.value = CSRF_TOKEN;
        form.appendChild(input);
    });
})();

// Prevent back-button cache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) window.location.reload();
});
window.addEventListener('popstate', function() {
    window.location.reload();
});
</script>
</body>
</html>