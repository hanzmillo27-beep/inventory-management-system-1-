<?php
namespace App\Models;
use App\Core\DB;
use PDO;

class Categories {
    private $db;
    public function __construct() { $this->db = DB::getDB(); }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY category_name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function countAllCategories() {
        $sql =("SELECT COUNT(*) as total FROM categories");
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ)->total;
    }

        public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE category_id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (category_name, description) Values (:name, :description)");
        return $stmt->execute([
            ':name' => trim($data['category_name']),
            ':description' => trim($data['description'])
        ]);
    }


    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE categories
            SET category_name = :name, description = :desc
            WHERE category_id = :id
        ");
        return $stmt->execute([
            ':id'   => $id,
            ':name' => trim($data['category_name']),
            ':desc' => trim($data['description'] ?? ''),
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE category_id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function nameExists($name, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM categories WHERE category_name = :name AND category_id != :id");
            $stmt->execute([':name' => $name, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM categories WHERE category_name = :name");
            $stmt->execute([':name' => $name]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}