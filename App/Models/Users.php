<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Users
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getDB();
    }

    public function getDB()
    {
        return $this->db;
    }

    public function getUsers()
    {
        $stmt = $this->db->query("
            SELECT u.user_id, u.username, u.email, u.is_active, u.created_at, r.role_name
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.role_id
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getUser($id)
    {
        $sql = "
            SELECT u.user_id, u.username, u.email, u.role_id, u.is_active, r.role_name
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.role_id
            WHERE u.user_id = :user_id
            LIMIT 1
        ";
        $query = $this->db->prepare($sql);
        $query->execute([':user_id' => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function findUser($username)
    {
        $sql = "
            SELECT u.user_id, u.username, u.password, u.role_id, u.is_active, r.role_name
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.role_id
            WHERE u.username = :username
            LIMIT 1
        ";
        $query = $this->db->prepare($sql);
        $query->execute([':username' => $username]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function add($data)
{
    // NEW: Create pending user instead of direct insert
    $token = $this->createPendingUser($data);
    
    if ($token) {
        return [
            'success' => true, 
            'token' => $token, 
            'message' => 'User created - pending verification'
        ];
    }
    
    return [
        'success' => false, 
        'message' => 'Failed to create pending user'
    ];
}
    public function edit($data)
    {
        // If new password exists, update it
        if (!empty($data['password'])) {
            $sql = "
                UPDATE users
                SET username = :username, email = :email, role_id = :role_id,
                    password = :password, is_active = :is_active
                WHERE user_id = :user_id
            ";
            $params = [
                ':user_id'   => $data['user_id'],
                ':username'  => trim($data['username']),
                ':email'     => trim($data['email']),
                ':role_id'   => $data['role_id'],
                ':password'  => password_hash($data['password'], PASSWORD_DEFAULT),
                ':is_active' => $data['is_active'],
            ];
        } else {
            // If no new password, don't update the password field
            $sql = "
                UPDATE users
                SET username = :username, email = :email, role_id = :role_id,
                    is_active = :is_active
                WHERE user_id = :user_id
            ";
            $params = [
                ':user_id'   => $data['user_id'],
                ':username'  => trim($data['username']),
                ':email'     => trim($data['email']),
                ':role_id'   => $data['role_id'],
                ':is_active' => (int)$data['is_active'],
            ];
        }

        $query = $this->db->prepare($sql);
        return $query->execute($params);
    }




    
    public function delete($id)
    {
        $sql = "DELETE FROM users WHERE user_id = :user_id";
        $query = $this->db->prepare($sql);
        return $query->execute([':user_id' => $id]);
    }

    public function getRoles()
    {
        $stmt = $this->db->query("SELECT role_id, role_name FROM roles ORDER BY role_id");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function usernameExists($username, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = :username AND user_id != :id");
            $stmt->execute([':username' => $username, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
            $stmt->execute([':username' => $username]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    public function emailExists($email, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = :email AND user_id != :id");
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    // Generate temporary password for admin reset
    public function generateTempPassword($length = 8)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $password;
    }

    // Admin reset password - set temp password and force change
    public function resetPassword($userId)
    {
        $tempPassword = $this->generateTempPassword();
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            UPDATE users
            SET password = :password,
                must_change_password = 1
            WHERE user_id = :user_id
        ");

        $result = $stmt->execute([
            ':password' => $hashedPassword,
            ':user_id'  => $userId,
        ]);

        return $result ? $tempPassword : false;
    }


    // ... YOUR EXISTING METHODS STAY THE SAME ...

    // ====== ADD THESE NEW METHODS BELOW ======

    /**
     * Create pending user for email verification
     */
    public function createPendingUser($data)
    {
        // Check if email already pending or exists
        if ($this->emailExistsPendingOrVerified($data['email'])) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $sql = "
            INSERT INTO user_verifications 
            (username, email, password, role_id, is_active, verification_token, token_expires, created_at) 
            VALUES (:username, :email, :password, :role_id, :is_active, :token, :expires, NOW())
        ";
        
        $query = $this->db->prepare($sql);
        $result = $query->execute([
            ':username'  => trim($data['username']),
            ':email'     => trim($data['email']),
            ':password'  => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role_id'   => $data['role_id'],
            ':is_active' => $data['is_active'],
            ':token'     => $token,
            ':expires'   => $expires
        ]);
        
        return $result ? $token : false;
    }

    /**
     * Verify user and move from pending to users table
     */
    public function verifyUser($token)
    {
        $this->db->beginTransaction();
        
        try {
            // Get pending user
            $sql = "
                SELECT * FROM user_verifications 
                WHERE verification_token = :token AND token_expires > NOW()
                LIMIT 1
            ";
            $query = $this->db->prepare($sql);
            $query->execute([':token' => $token]);
            $pendingUser = $query->fetch(PDO::FETCH_ASSOC);
            
            if (!$pendingUser) {
                $this->db->rollBack();
                return false;
            }
            
            // Insert into users table
            $userSql = "
                INSERT INTO users (username, email, password, role_id, is_active, created_at) 
                VALUES (:username, :email, :password, :role_id, :is_active, :created_at)
            ";
            $userQuery = $this->db->prepare($userSql);
            $userSuccess = $userQuery->execute([
                ':username'   => $pendingUser['username'],
                ':email'      => $pendingUser['email'],
                ':password'   => $pendingUser['password'],
                ':role_id'    => $pendingUser['role_id'],
                ':is_active'  => $pendingUser['is_active'],
                ':created_at' => $pendingUser['created_at']
            ]);
            
            if ($userSuccess) {
                // Delete from pending
                $deleteSql = "DELETE FROM user_verifications WHERE id = :id";
                $deleteQuery = $this->db->prepare($deleteSql);
                $deleteQuery->execute([':id' => $pendingUser['id']]);
                
                $this->db->commit();
                return true;
            }
            
            $this->db->rollBack();
            return false;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Check if email exists in users OR user_verifications
     */
    public function emailExistsPendingOrVerified($email, $excludeId = null)
    {
        $sql = "
            SELECT COUNT(*) as total FROM (
                SELECT email FROM users WHERE email = :email
                UNION ALL
                SELECT email FROM user_verifications WHERE email = :email
            ) as combined
        ";
        
        $query = $this->db->prepare($sql);
        $query->execute([':email' => $email]);
        $count = $query->fetch(PDO::FETCH_ASSOC)['total'];
        
        return (int)$count > 0;
    }

    /**
     * Get pending verification users for admin dashboard
     */
    public function getPendingUsers()
    {
        $sql = "
            SELECT uv.*, r.role_name
            FROM user_verifications uv
            LEFT JOIN roles r ON uv.role_id = r.role_id
            WHERE uv.token_expires > NOW()
            ORDER BY uv.created_at DESC
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Resend verification email
     */
    public function resendVerification($token)
    {
        $sql = "
            SELECT * FROM user_verifications 
            WHERE verification_token = :token AND token_expires > NOW()
            LIMIT 1
        ";
        $query = $this->db->prepare($sql);
        $query->execute([':token' => $token]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Clean expired pending users (run via cron)
     */
    public function cleanupExpiredPending()
    {
        $sql = "DELETE FROM user_verifications WHERE token_expires < NOW()";
        $stmt = $this->db->query($sql);
        return $stmt->rowCount();
    }

    // ====== END NEW METHODS ======
}