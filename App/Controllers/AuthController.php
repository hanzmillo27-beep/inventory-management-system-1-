<?php
namespace App\Controllers;
use App\Core\View;
use App\Models\Users;

class AuthController extends AppController
{
    protected $Users;

    public function __construct()
    {
        parent::__construct();
        $this->Users = new Users();
    }

function login()
{

    if (!empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'Dashboard/index');
        exit();
    }
        // Generate CSRF token for the login form
        $csrfToken = $this->generateCsrfToken();

    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        // Rate Limiting - Max 5 attempts per 15 minutes
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_attempt_time'] = time();
        }
        
        // Reset counter after 15 minutes (900 seconds)
        if (time() - $_SESSION['last_attempt_time'] > 900) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_attempt_time'] = time();
        }

        // Check if exceeded limit
        if ($_SESSION['login_attempts'] >= 5) {
            $remainingSeconds = 900 - (time() - $_SESSION['last_attempt_time']);
            $remainingMinutes = ceil($remainingSeconds / 60);
            $error = "Too many login attempts. Please try again in $remainingMinutes minute(s).";
            View::setLayout('login');
            View::render('Auth/login', ['error' => $error, 'csrfToken' => $csrfToken]);
            return;
        }

        // Increment attempt counter
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();

        $recaptchaSecretkey = "6Lf6KZIsAAAAACZ0TiBp0yUCDhCMtLHNG9_I06bW";
        // Validate reCAPTCHA
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
        
        if (empty($recaptchaResponse)) {
            $error = 'Please complete the CAPTCHA verification.';
        } else {
            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecretkey&response=$recaptchaResponse");
            $responseKeys = json_decode($response, true);

            if (!$responseKeys["success"]) {
                $error = 'CAPTCHA verification failed. Please try again.';
            }
        }

        // Proceed only if no CAPTCHA error
        if (!$error) {
            $this->validateCsrf(); // Validate CSRF token
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($username) || empty($password)) 
            {
                $error = 'Please enter both username and password';
            }
            else 
            {
                $user = $this->Users->findUser($username);
                if ($user && $user->is_active == 1 && password_verify($password, $user->password)) 
                {
                    // SECURITY: Regenerate session ID to prevent session fixation attacks
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user->user_id;
                    $_SESSION['username'] = $user->username;
                    $_SESSION['role'] = strtolower($user->role_name);
                    $_SESSION['role_id'] = $user->role_id;
                    
                    // Reset login attempts on successful login
                    $_SESSION['login_attempts'] = 0;
                    
                    // Update last_login timestamp
                    $updateStmt = $this->Users->getDB()->prepare("UPDATE users SET last_login = NOW() WHERE user_id = :user_id");
                    $updateStmt->execute([':user_id' => $user->user_id]);
                    
                    header('Location: ' . BASE_URL . 'Dashboard/index');
                    exit();
                } 
                elseif ($user && $user->is_active == 0)
                {
                    $error = 'Your account is inactive. Please contact the administrator.';
                }
                else 
                {
                    $error = 'Invalid username or password';
                }
            }
        }
    }

    // All cases (GET + failed POST) render here
    View::setLayout('login');
    View::render('Auth/login', ['error' => $error, 'csrfToken' => $csrfToken]);
}
    
        function logout()
        {
            session_unset();
            session_destroy();
            header('Location: ' . BASE_URL . 'Auth/login');
            exit();
        }
    }