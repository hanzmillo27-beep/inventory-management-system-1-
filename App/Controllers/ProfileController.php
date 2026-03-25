<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Profile;

class ProfileController extends AppController
{
    protected $Profile;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Profile = new Profile();
    }

    // -------------------------------------------------------
    // INDEX — View & Edit Profile
    // -------------------------------------------------------
    public function index()
    {
        $csrfToken = $this->generateCsrfToken();
        $user      = $this->Profile->getById($_SESSION['user_id']);
        $error     = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
            $this->validateCsrf();

            $username       = trim($_POST['username'] ?? '');
            $email          = trim($_POST['email'] ?? '');
            $full_name      = trim($_POST['full_name'] ?? '');
            $contact_number = trim($_POST['contact_number'] ?? '');

            if (empty($username) || empty($email)) {
                $error = "Username and email are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif ($this->Profile->usernameExists($username, $_SESSION['user_id'])) {
                $error = "Username already taken.";
            } elseif ($this->Profile->emailExists($email, $_SESSION['user_id'])) {
                $error = "Email already in use.";
            } else {
                if ($this->Profile->updateProfile($_SESSION['user_id'], [
                    'username'       => $username,
                    'email'          => $email,
                    'full_name'      => $full_name,
                    'contact_number' => $contact_number,
                ])) {
                    $_SESSION['username'] = $username;
                    $_SESSION['flash_success'] = "Profile updated successfully!";
                    header('Location: ' . BASE_URL . 'Profile');
                    exit();
                } else {
                    $error = "Failed to update profile.";
                }
            }
        }

        View::setLayout('default');
        View::render('Profile/index', [
            'user'      => $user,
            'error'     => $error,
            'csrfToken' => $csrfToken,
            'title'     => 'My Profile',
        ]);
    }

    // -------------------------------------------------------
    // CHANGE PASSWORD
    // -------------------------------------------------------
    public function changePassword()
    {
        $csrfToken = $this->generateCsrfToken();
        $error     = null;
        $forced    = $this->Profile->mustChangePassword($_SESSION['user_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $current_password = $_POST['current_password'] ?? '';
            $new_password     = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (!$forced && empty($current_password)) {
                $error = "Current password is required.";
            } elseif (empty($new_password) || empty($confirm_password)) {
                $error = "New password and confirmation are required.";
            } elseif (strlen($new_password) < 8) {
                $error = "Password must be at least 8 characters.";
            } elseif ($new_password !== $confirm_password) {
                $error = "Passwords do not match.";
            } else {
                // Verify current password if not forced
                if (!$forced) {
                    $user = $this->Profile->getById($_SESSION['user_id']);
                    if (!password_verify($current_password, $user->password)) {
                        $error = "Current password is incorrect.";
                    }
                }

                if (!$error) {
                    if ($this->Profile->changePassword($_SESSION['user_id'], $new_password)) {
                        $_SESSION['flash_success'] = "Password changed successfully!";
                        header('Location: ' . BASE_URL . 'Dashboard/index');
                        exit();
                    } else {
                        $error = "Failed to change password.";
                    }
                }
            }
        }

        View::setLayout('default');
        View::render('Profile/changePassword', [
            'error'     => $error,
            'csrfToken' => $csrfToken,
            'forced'    => $forced,
            'title'     => 'Change Password',
        ]);
    }
}