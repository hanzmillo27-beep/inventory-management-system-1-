<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Products
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getDB();
    }

    // -------------------------------------------------------
    // READ
    // -------------------------------------------------------

    public function getProduct($search = '', $categoryId = null, $supplierId = null)
    {
        $sql = "
            SELECT p.*, c.category_name, s.supplier_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
            WHERE p.is_deleted = 0
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND p.product_name LIKE :search";
            $params[':search'] = "%$search%";
        }

        if ($categoryId !== null && $categoryId !== '') {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = (int)$categoryId;
        }

        if ($supplierId !== null && $supplierId !== '') {
            $sql .= " AND p.supplier_id = :supplier_id";
            $params[':supplier_id'] = (int)$supplierId;
        }

        $sql .= " ORDER BY p.product_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function countAll()
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM products WHERE is_deleted = 0");
        return (int) $stmt->fetch(PDO::FETCH_OBJ)->total;
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.category_name, s.supplier_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
            WHERE p.product_id = :id AND p.is_deleted = 0
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getLowStockCount(int $threshold = 10): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS cnt
            FROM products
            WHERE stock_quantity <= :threshold AND is_deleted = 0
        ");
        $stmt->execute([':threshold' => $threshold]);
        return (int) $stmt->fetch(PDO::FETCH_OBJ)->cnt;
    }

    public function getLowStockList(int $limit = 5, int $threshold = 10)
    {
        $stmt = $this->db->prepare("
            SELECT product_name, stock_quantity, reorder_level, unit, price
            FROM products
            WHERE stock_quantity <= :threshold AND is_deleted = 0
            ORDER BY stock_quantity ASC
            LIMIT :lim
        ");
        $stmt->bindValue(':threshold', $threshold, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getTotalStockValue(): float
    {
        $stmt = $this->db->query("
            SELECT COALESCE(SUM(stock_quantity * price), 0) AS total_value
            FROM products WHERE is_deleted = 0
        ");
        return (float) $stmt->fetch(PDO::FETCH_OBJ)->total_value;
    }



    // -------------------------------------------------------
    // CREATE
    // -------------------------------------------------------

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (
                category_id, supplier_id, product_name, product_image,
                unit, description, price, reorder_level, created_at
            ) VALUES (
                :cat, :sup, :name, :img,
                :unit, :desc, :price, :reorder, NOW()
            )
        ");

        return $stmt->execute([
            ':cat'     => $data['category_id'] ?: null,
            ':sup'     => $data['supplier_id'] ?: null,
            ':name'    => trim($data['product_name']),
            ':img'     => $data['product_image'] ?? null,
            ':unit'    => trim($data['unit'] ?? 'pcs'),
            ':desc'    => trim($data['description'] ?? ''),
            ':price'   => (float)($data['price'] ?? 0),
            ':reorder' => (int)($data['reorder_level'] ?? 10),
        ]);
    }

    // -------------------------------------------------------
    // UPDATE
    // -------------------------------------------------------

    public function update($id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products SET
                product_name  = :name,
                product_image = :img,
                category_id   = :cat,
                supplier_id   = :sup,
                unit          = :unit,
                description   = :desc,
                price         = :price,
                reorder_level = :reorder
            WHERE product_id = :id AND is_deleted = 0
        ");

        return $stmt->execute([
            ':id'      => $id,
            ':name'    => trim($data['product_name']),
            ':img'     => $data['product_image'] ?? null,
            ':cat'     => $data['category_id'] ?: null,
            ':sup'     => $data['supplier_id'] ?: null,
            ':unit'    => trim($data['unit'] ?? 'pcs'),
            ':desc'    => trim($data['description'] ?? ''),
            ':price'   => (float)($data['price'] ?? 0),
            ':reorder' => (int)($data['reorder_level'] ?? 10),
        ]);
    }

    // -------------------------------------------------------
    // DELETE (Soft Delete)
    // -------------------------------------------------------

    public function delete($id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products SET is_deleted = 1 WHERE product_id = :id
        ");
        return $stmt->execute([':id' => $id]);
    }
}