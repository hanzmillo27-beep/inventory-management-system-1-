<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Login</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body {
            background-image: url('<?= BASE_URL ?>img/background.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        /* Input Groups - Enhanced Glass Effect */
        .input-group {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .input-group-text {
            background: rgba(13, 110, 253, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(13, 110, 253, 0.2);
            border-right: none;
            color: #0d6efd;
            padding: 0.75rem 1rem;
            font-size: 1.1rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(13, 110, 253, 0.2);
            border-left: none;
            color: #212529;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 500;
        }

        .form-control::placeholder {
            color: rgba(108, 117, 125, 0.7);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 1);
            border-color: rgba(13, 110, 253, 0.5);
            color: #212529;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        /* Password Toggle Button - Enhanced */
        .btn-toggle-password {
            background: rgba(13, 110, 253, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(13, 110, 253, 0.2);
            border-left: none;
            color: #0d6efd;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .btn-toggle-password:hover {
            background: rgba(13, 110, 253, 0.2);
            color: #0d6efd;
        }

        /* Login Button - Enhanced Glass */
        .btn-login {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(13, 110, 253, 0.3);
            padding: 0.875rem 2rem;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 10px;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0a58ca 0%, #084298 100%);
            border-color: rgba(13, 110, 253, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-login.loading::after {
            content: '';
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-left: 10px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-5">
                <div class="card shadow-sm glass-card text-white p-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="h4 fw-bold mb-1 text-dark"><?= $title ?? APP_NAME ?></h2>
                            <p class="text-muted mb-0"><?= $subtitle ?? 'Sign in to continue' ?></p>
                        </div>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <?= $content ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
