<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class StockMovements
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getDB();
    }

    // Get all movements, with optional filter by product and type
    public function getAll($product_id = null, $type = '')
    {
        $sql = "
            SELECT sm.*, p.product_name, u.username
            FROM stock_movements sm
            LEFT JOIN products p ON sm.product_id = p.product_id
            LEFT JOIN users u ON sm.user_id = u.user_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($product_id)) {
            $sql .= " AND sm.product_id = :product_id";
            $params[':product_id'] = $product_id;
        }

        if (!empty($type)) {
            $sql .= " AND sm.movement_type = :type";
            $params[':type'] = $type;
        }

        $sql .= " ORDER BY sm.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT sm.*, p.product_name, u.username
            FROM stock_movements sm
            LEFT JOIN products p ON sm.product_id = p.product_id
            LEFT JOIN users u ON sm.user_id = u.user_id
            WHERE sm.movement_id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Get the most recent movements for dashboard
    public function getRecent($limit = 10)
    {
        $stmt = $this->db->prepare("
            SELECT sm.*, p.product_name, u.username
            FROM stock_movements sm
            LEFT JOIN products p ON sm.product_id = p.product_id
            LEFT JOIN users u ON sm.user_id = u.user_id
            ORDER BY sm.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Manual stock adjustment (IN, OUT, ADJUSTMENT)
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO stock_movements (product_id, user_id, movement_type, quantity, notes, created_at)
            VALUES (:product_id, :user_id, :movement_type, :quantity, :notes, NOW())
        ");
        return $stmt->execute([
            ':product_id'    => $data['product_id'],
            ':user_id'       => $data['user_id'],
            ':movement_type' => $data['movement_type'],
            ':quantity'      => (int)$data['quantity'],
            ':notes'         => trim($data['notes'] ?? ''),
        ]);
    }

    // Update product stock based on movement type
    // IN = dagdag, OUT = bawas, ADJUSTMENT = set directly
    public function applyToStock($product_id, $movement_type, $quantity)
    {
        if ($movement_type === 'IN') {
            $sql = "UPDATE products SET stock_quantity = stock_quantity + :qty WHERE product_id = :id";
        } elseif ($movement_type === 'OUT') {
            $sql = "UPDATE products SET stock_quantity = stock_quantity - :qty WHERE product_id = :id";
        } elseif ($movement_type === 'ADJUSTMENT') {
            $sql = "UPDATE products SET stock_quantity = :qty WHERE product_id = :id";
        } else {
            return false;
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':qty' => (int)$quantity, ':id' => $product_id]);
    }

    // Do in one transaction: log movement + update stock
    public function logAndApply($data)
    {
        try {
            $this->db->beginTransaction();

            // Check if there's enough stock before OUT
            if ($data['movement_type'] === 'OUT') {
                $stmt = $this->db->prepare("SELECT stock_quantity FROM products WHERE product_id = :id");
                $stmt->execute([':id' => $data['product_id']]);
                $product = $stmt->fetch(PDO::FETCH_OBJ);

                if (!$product || $product->stock_quantity < (int)$data['quantity']) {
                    $this->db->rollBack();
                    return false; // Not enough stock
                }
            }

            // Log the movement
            $this->create($data);

            // Update the stock
            $this->applyToStock($data['product_id'], $data['movement_type'], $data['quantity']);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}