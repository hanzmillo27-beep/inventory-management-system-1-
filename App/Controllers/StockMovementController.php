<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\StockMovements;
use App\Models\Products;

class StockMovementController extends AppController
{
    protected $StockMovements;
    protected $Products;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->StockMovements = new StockMovements();
        $this->Products       = new Products();
    }

    // List of all stock movements
    public function index()
    {
        $this->requireViewerOrHigher();

        $product_id = $_POST['product_id'] ?? null;
        $type       = $_POST['type'] ?? '';

        $movements = $this->StockMovements->getAll($product_id, $type);
        $products  = $this->Products->getProduct();

        View::setLayout('default');
        View::render('StockMovement/index', [
            'movements'  => $movements,
            'products'   => $products,
            'product_id' => $product_id,
            'type'       => $type

        ]);
    }

    // Manual stock movement (IN, OUT, ADJUSTMENT)
    public function add()
    {
        $this->requireStaffOrHigher();

        $error    = null;
        $products = $this->Products->getProduct();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf(); // Validate CSRF token
            $product_id    = $_POST['product_id'] ?? null;
            $movement_type = $_POST['movement_type'] ?? '';
            $quantity      = (int)($_POST['quantity'] ?? 0);
            $notes         = trim($_POST['notes'] ?? '');

            // Validation
            if (empty($product_id)) {
                $error = "Please select a product.";
            } elseif (empty($movement_type) || !in_array($movement_type, ['IN', 'OUT', 'ADJUSTMENT'])) {
                $error = "Please select a valid movement type.";
            } elseif ($quantity <= 0) {
                $error = "Quantity must be greater than 0.";
            } else {
                $data = [
                    'product_id'    => $product_id,
                    'user_id'       => $_SESSION['user_id'],
                    'movement_type' => $movement_type,
                    'quantity'      => $quantity,
                    'notes'         => $notes,
                ];

                $result = $this->StockMovements->logAndApply($data);

                if ($result) {
                    $_SESSION['flash_success'] = "Stock movement recorded successfully!";
                    header('Location: ' . BASE_URL . 'StockMovement');
                    exit();
                } else {
                    // If false result, possibly not enough stock
                    if ($movement_type === 'OUT') {
                        $error = "Not enough stock to perform this operation.";
                    } else {
                        $error = "Failed to record stock movement. Please try again.";
                    }
                }
            }
        }

        View::setLayout('default');
        View::render('StockMovement/add', [
            'error'    => $error,
            'products' => $products,
            'old'      => $_POST
        ]);
    }

    // View details of a movement
    public function view($id = null)
    {
        $this->requireViewerOrHigher();

        $movement = $this->StockMovements->getById($id);

        if (!$movement) {
            $_SESSION['flash_error'] = "Stock movement not found.";
            header('Location: ' . BASE_URL . 'StockMovement');
            exit();
        }

        View::setLayout('default');
        View::render('StockMovement/view', [
            'movement' => $movement
        ]);
    }
}