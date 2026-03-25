<?php

namespace App\Controllers;
class AppController
{
    protected array $loadedModels = [];

    public function __construct()
    {
        $this->loadDefaultModel();
        $this->generateCsrfToken();
    }

    /**
     * Automatically loads model based on controller name
     */
    protected function loadDefaultModel()
    {
        $className = get_class($this);
        // Get only the last part (UsersController)
        $parts = explode('\\', $className);
        $controller = end($parts);

        // Remove "Controller" to get the model name (Users)
        $model = str_replace('Controller', '', $controller);

        // Load the model
        $this->loadModel($model);
    }

    /**
     * Manually load any model (like CakePHP)
     */
    protected function loadModel(string $model)
    {
        $modelClass = "App\\Models\\{$model}";

        if (!class_exists($modelClass)) {
            return; // Or throw exception if you prefer strict behavior
        }

        $this->$model = new $modelClass();
        $this->loadedModels[] = $model;
    }

    protected function requireLogin()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'Auth/login');
            exit();
        }
    }

    protected function requireRole($allowedRoles)
    {
        $this->requireLogin();
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], (array)$allowedRoles)) {
                header('Location: ' . BASE_URL . 'Dashboard/index?error=access_denied');
                exit();
            }
    }

    protected function requireAdmin()
    {
        $this->requireRole('admin');
    }

    protected function requireStaffOrHigher()
    {
        $this->requireRole(['admin', 'staff']);
    }

    protected function requireViewerOrHigher()
    {

        $this->requireRole(['admin', 'staff', 'viewer']);
        
    }

    // Generate CSRF token for forms
    protected function generateCsrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Verify CSRF token on form submission
        protected function validateCsrf()
    {
        $token = $_POST['_csrf_token'] ?? '';
        if (empty($token) || $_SESSION['csrf_token'] !== $token) {
            http_response_code(403);
            die("Invalid or missing CSRF token. Please go back and try again.");
        }
    }

}
