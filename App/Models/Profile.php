<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Profile
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getDB();
    }

    // Get profile of current user (including password for verification)
    public function getById($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT u.user_id, u.username, u.email, u.password,
                   u.must_change_password, u.is_active, u.created_at, u.last_login,
                   r.role_name,
                   p.full_name, p.contact_number
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.role_id
            LEFT JOIN user_profiles p ON u.user_id = p.user_id
            WHERE u.user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Update username, email, full_name, and contact_number
    public function updateProfile($user_id, $data)
    {
        // Update users table
        $stmt = $this->db->prepare("
            UPDATE users
            SET username = :username,
                email    = :email
            WHERE user_id = :user_id
        ");
        $stmt->execute([
            ':user_id'  => $user_id,
            ':username' => trim($data['username']),
            ':email'    => trim($data['email']),
        ]);

        // Check if profile exists
        $checkStmt = $this->db->prepare("SELECT profile_id FROM user_profiles WHERE user_id = :user_id");
        $checkStmt->execute([':user_id' => $user_id]);
        $profileExists = $checkStmt->fetch(PDO::FETCH_OBJ);

        if ($profileExists) {
            // Update existing profile
            $profileStmt = $this->db->prepare("
                UPDATE user_profiles
                SET full_name = :full_name,
                    contact_number = :contact_number
                WHERE user_id = :user_id
            ");
        } else {
            // Insert new profile
            $profileStmt = $this->db->prepare("
                INSERT INTO user_profiles (user_id, full_name, contact_number)
                VALUES (:user_id, :full_name, :contact_number)
            ");
        }

        return $profileStmt->execute([
            ':user_id'        => $user_id,
            ':full_name'      => trim($data['full_name'] ?? ''),
            ':contact_number' => trim($data['contact_number'] ?? ''),
        ]);
    }

    // Update password and clear the must_change_password flag
    public function changePassword($user_id, $new_password)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password             = :password,
                must_change_password = 0
            WHERE user_id = :user_id
        ");
        return $stmt->execute([
            ':password' => password_hash($new_password, PASSWORD_DEFAULT),
            ':user_id'  => $user_id,
        ]);
    }

    // Check if password change is required (first login)
    public function mustChangePassword($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT must_change_password FROM users WHERE user_id = :user_id
        ");
        $stmt->execute([':user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result && $result->must_change_password == 1;
    }

    // Check if username already exists (exclude current user)
    public function usernameExists($username, $excludeId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM users
            WHERE username = :username AND user_id != :id
        ");
        $stmt->execute([':username' => $username, ':id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    // Check if email already exists (exclude current user)
    public function emailExists($email, $excludeId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM users
            WHERE email = :email AND user_id != :id
        ");
        $stmt->execute([':email' => $email, ':id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}   