
<?php if (isset($_SESSION['flash_success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <?= htmlspecialchars($_SESSION['flash_success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['flash_success']); endif; ?>

<?php if (isset($_SESSION['flash_error'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <?= htmlspecialchars($_SESSION['flash_error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['flash_error']); endif; ?>

<form method="POST" action="<?= BASE_URL ?>Auth/login" id="loginForm">
    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-person"></i>
            </span>
            <input type="text"
                name="username"
                id="username"
                class="form-control"
                placeholder="Enter your username"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                required
                autofocus
                autocomplete="username">
        </div>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock"></i>
            </span>
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control"
                   placeholder="Enter your password"
                   required
                   autocomplete="current-password">
            <button type="button"
                    class="btn-toggle-password"
                    onclick="togglePassword()"
                    tabindex="-1">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
        </div>
    </div>

    <div class="mb-3 d-flex justify-content-center">
        <div class="g-recaptcha" data-sitekey="6Lf6KZIsAAAAAF0Ky9jJxJDgOa4E4KBxhHymP3UQ"></div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-login" id="loginBtn">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </div>


</form>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
}

// Add loading state on form submit
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('loginBtn');
    btn.classList.add('loading');
    btn.disabled = true;
});
</script>
