<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Users;
use App\Services\MailService; // Add this import

class UsersController extends AppController
{
    protected $Users;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Users = new Users();
    }

    public function index()
    {
        $this->requireAdmin();

        // Existing verified users
        $users = $this->Users->getUsers();
        
        // NEW: Pending verification users
        $pendingUsers = $this->Users->getPendingUsers();

        View::setLayout('default');
        View::render('Users/index', [
            'users' => $users,
            'pendingUsers' => $pendingUsers // NEW
        ]);
    }

    public function add()
    {
        $this->requireAdmin();

        $error = null;
        $roles = $this->Users->getRoles();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id  = $_POST['role_id'] ?? '';
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if (empty($username) || empty($email) || empty($password) || empty($role_id)) {
                $error = "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif (strlen($password) < 6) {
                $error = "Password must be at least 6 characters.";
            } elseif ($this->Users->usernameExists($username)) {
                $error = "Username already taken.";
            } elseif ($this->Users->emailExistsPendingOrVerified($email)) {
                $error = "Email already exists (pending verification or verified).";
            } else {
                $data = [
                    'username'  => $username,
                    'email'     => $email,
                    'password'  => $password,
                    'role_id'   => $role_id,
                    'is_active' => $is_active,
                ];

                $result = $this->Users->add($data);
                
                if ($result['success']) {
                    // Send verification email
                    try {
                        $mailService = new MailService();
                        $mailResult = $mailService->sendVerificationEmail($data, $result['token']);
                        
                        if ($mailResult['success']) {
                            $_SESSION['flash_success'] = "User created! Verification email sent to {$email}.";
                        } else {
                            $_SESSION['flash_warning'] = "User created (pending verification). Email failed. Token: " . $result['token'];
                        }
                    } catch (Exception $e) {
                        $_SESSION['flash_warning'] = "User created but email unavailable. Token: " . $result['token'];
                    }
                    
                    header('Location: ' . BASE_URL . 'Users');
                    exit();
                } else {
                    $error = $result['message'] ?? "Failed to create user.";
                }
            }
        }

        View::setLayout('default');
        View::render('Users/add', [
            'error' => $error,
            'roles' => $roles,
            'old'   => $_POST,
        ]);
    }

    // FIXED: Router expects Users/verify?token=xyz
    public function verify()
    {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['flash_error'] = 'Invalid verification link';
            header('Location: ' . BASE_URL . 'Users');
            exit;
        }
        
        if ($this->Users->verifyUser($token)) {
            $_SESSION['flash_success'] = '✅ Account verified successfully!';
        } else {
            $_SESSION['flash_error'] = '❌ Invalid or expired verification link.';
        }
        
        header('Location: ' . BASE_URL . 'Users');
        exit;
    }

    // NEW: Manual verify from admin dashboard
    public function adminVerify()
    {
        $this->requireAdmin();
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['flash_error'] = 'No token provided';
            header('Location: ' . BASE_URL . 'Users');
            exit;
        }
        
        if ($this->Users->verifyUser($token)) {
            $_SESSION['flash_success'] = 'User manually verified!';
        } else {
            $_SESSION['flash_error'] = 'Failed to verify user.';
        }
        
        header('Location: ' . BASE_URL . 'Users');
        exit;
    }

    // NEW: Resend verification email
    public function resend()
    {
        $this->requireAdmin();
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['flash_error'] = 'No token provided';
            header('Location: ' . BASE_URL . 'Users');
            exit;
        }
        
        $pending = $this->Users->resendVerification($token);
        if ($pending) {
            try {
                $mailService = new MailService();
                $mailService->sendVerificationEmail($pending, $token);
                $_SESSION['flash_success'] = 'Verification email resent to ' . $pending['email'];
            } catch (Exception $e) {
                $_SESSION['flash_error'] = 'Resent failed: Email service unavailable';
            }
        } else {
            $_SESSION['flash_error'] = 'Pending user not found or expired';
        }
        
        header('Location: ' . BASE_URL . 'Users');
        exit;
    }

    // NEW: Delete pending user
    public function deletePending($id = null)
    {
        $this->requireAdmin();
        
        $sql = "DELETE FROM user_verifications WHERE id = :id";
        $stmt = $this->Users->getDB()->prepare($sql);
        
        if ($stmt->execute([':id' => $id])) {
            $_SESSION['flash_success'] = 'Pending user deleted!';
        } else {
            $_SESSION['flash_error'] = 'Failed to delete pending user';
        }
        
        header('Location: ' . BASE_URL . 'Users');
        exit;
    }

    public function edit($id = null)
    {
        $this->requireAdmin();

        $user  = $this->Users->getUser($id);
        $roles = $this->Users->getRoles();
        $error = null;

        if (!$user) {
            $_SESSION['flash_error'] = "User not found.";
            header('Location: ' . BASE_URL . 'Users');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id  = $_POST['role_id'] ?? '';

            // Check against both tables for email
            if (empty($username) || empty($email) || empty($role_id)) {
                $error = "Username, email, and role are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif (!empty($password) && strlen($password) < 6) {
                $error = "Password must be at least 6 characters.";
            } elseif ($this->Users->usernameExists($username, $id)) {
                $error = "Username already taken.";
            } elseif ($this->Users->emailExistsPendingOrVerified($email, $id)) {
                $error = "Email already in use.";
            } else {
                $data = [
                    'user_id'   => $id,
                    'username'  => $username,
                    'email'     => $email,
                    'password'  => $password,
                    'role_id'   => $role_id,
                    'is_active' => isset($_POST['is_active']) ? 1 : 0,
                ];
                
                if ($this->Users->edit($data)) {
                    $_SESSION['flash_success'] = "User updated successfully!";
                    header('Location: ' . BASE_URL . 'Users');
                    exit();
                } else {
                    $error = "Failed to update user.";
                }
            }
        }

        View::setLayout('default');
        View::render('Users/edit', [
            'user'  => $user,
            'roles' => $roles,
            'error' => $error,
            'old'   => $_POST ?: (array)$user,
        ]);
    }

    public function delete($id = null)
    {
        $this->requireAdmin();

        if ((int)$id === (int)$_SESSION['user_id']) {
            $_SESSION['flash_error'] = "You cannot delete your own account.";
            header('Location: ' . BASE_URL . 'Users');
            exit();
        }

        if ($this->Users->delete($id)) {
            $_SESSION['flash_success'] = "User deleted successfully!";
        } else {
            $_SESSION['flash_error'] = "Failed to delete user.";
        }

        header('Location: ' . BASE_URL . 'Users');
        exit();
    }

    public function resetPassword($id = null)
    {
        $this->requireAdmin();
        $this->validateCsrf();

        if ((int)$id === (int)$_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Use "Change Password" to update your own password.']);
            exit();
        }

        $user = $this->Users->getUser($id);
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found.']);
            exit();
        }

        $tempPassword = $this->Users->resetPassword($id);

        if ($tempPassword) {
            echo json_encode([
                'success'       => true,
                'tempPassword'  => $tempPassword,
                'username'      => $user->username,
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reset password.']);
        }
        exit();
    }
}