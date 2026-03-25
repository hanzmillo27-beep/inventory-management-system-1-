<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Suppliers
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getDB();
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function countAllSuppliers()
    {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM suppliers");
        return $stmt->fetch(PDO::FETCH_OBJ)->total;
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM suppliers WHERE supplier_id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO suppliers (supplier_name, contact_person, email, phone, address, created_at)
            VALUES (:name, :contact, :email, :phone, :address, NOW())
        ");
        return $stmt->execute([
            ':name'    => trim($data['supplier_name']),
            ':contact' => trim($data['contact_person'] ?? ''),
            ':email'   => trim($data['email'] ?? ''),
            ':phone'   => trim($data['phone'] ?? ''),
            ':address' => trim($data['address'] ?? ''),
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE suppliers
            SET supplier_name  = :name,
                contact_person = :contact,
                email          = :email,
                phone          = :phone,
                address        = :address,  
                updated_at     = :updated_at
            WHERE supplier_id = :id
        ");
        return $stmt->execute([
            ':id'      => $id,
            ':name'    => trim($data['supplier_name']),
            ':contact' => trim($data['contact_person'] ?? ''),
            ':email'   => trim($data['email'] ?? ''),
            ':phone'   => trim($data['phone'] ?? ''),
            ':address' => trim($data['address'] ?? ''),
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM suppliers WHERE supplier_id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function nameExists($name, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM suppliers WHERE supplier_name = :name AND supplier_id != :id");
            $stmt->execute([':name' => $name, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM suppliers WHERE supplier_name = :name");
            $stmt->execute([':name' => $name]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}