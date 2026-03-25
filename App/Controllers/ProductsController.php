<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Products;
use App\Models\Categories;
use App\Models\Suppliers;

class ProductsController extends AppController
{
    protected $Products;
    protected $Categories;
    protected $Suppliers;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Products    = new Products();
        $this->Categories  = new Categories();
        $this->Suppliers   = new Suppliers();
    }

    // -------------------------------------------------------
    // INDEX
    // -------------------------------------------------------
    public function index()
    {
        $this->requireViewerOrHigher();

        $search      = $_POST['search'] ?? $_GET['search'] ?? '';
        $categoryId  = $_GET['category_id'] ?? null;
        
        $products    = $this->Products->getProduct($search, $categoryId, null);
        $categories  = $this->Categories->getAll() ?? [];

        View::setLayout('default');
        View::render('Products/index', [
            'products'    => $products,
            'search'      => $search,
            'categoryId'  => $categoryId,
            'categories'  => $categories,
        ]);
    }

    // -------------------------------------------------------
    // ADD
    // -------------------------------------------------------
    public function add()
    {
        $this->requireAdmin();

        $categories    = $this->Categories->getAll() ?? [];
        $suppliers     = $this->Suppliers->getAll() ?? [];
        $error         = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $imageName = null;

            if (!empty($_FILES['product_image']['name'])) {
                $file      = $_FILES['product_image'];
                $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed   = ['jpg', 'jpeg', 'png', 'webp'];
                $uploadDir = UPLOAD_PATH;

                if (!in_array($ext, $allowed)) {
                    $error = "Invalid image format. Allowed: JPG, PNG, WEBP.";
                } elseif ($file['size'] > 2 * 1024 * 1024) {
                    $error = "Image must not exceed 2MB.";
                } else {
                    $imageName = uniqid('product_') . '.' . $ext;
                    move_uploaded_file($file['tmp_name'], $uploadDir . $imageName);
                }
            }

            if (!$error) {
                $productName = trim($_POST['product_name'] ?? '');
                $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
                $supplierId = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;

                if (empty($productName)) {
                    $error = "Product name is required.";
                } elseif (empty($categoryId)) {
                    $error = "Category is required.";
                } elseif (empty($supplierId)) {
                    $error = "Supplier is required.";
                } elseif ((float)($_POST['price'] ?? 0) < 0) {
                    $error = "Price cannot be negative.";
                } else {
                    $data = [
                        'product_name'  => $productName,
                        'category_id'   => $categoryId,
                        'supplier_id'   => $supplierId,
                        'unit'          => trim($_POST['unit'] ?? 'pcs'),
                        'description'   => trim($_POST['description'] ?? ''),
                        'price'         => (float)($_POST['price'] ?? 0),
                        'reorder_level' => (int)($_POST['reorder_level'] ?? 10),
                        'product_image' => $imageName,
                    ];

                    if ($this->Products->create($data)) {
                        $_SESSION['flash_success'] = "Product added successfully!";
                        header('Location: ' . BASE_URL . 'Products/index');
                        exit();
                    } else {
                        $error = "Failed to add product.";
                    }
                }
            }
        }

        View::setLayout('default');
        View::render('Products/add', [
            'categories' => $categories,
            'suppliers'  => $suppliers,
            'error'      => $error,
            'old'        => $_POST,
        ]);
    }

    // -------------------------------------------------------
    // EDIT
    // -------------------------------------------------------
    public function edit($id)
    {
        $this->requireAdmin();

        $product       = $this->Products->getById($id);

        if (!$product) {
            $_SESSION['flash_error'] = "Product not found.";
            header('Location: ' . BASE_URL . 'Products/index');
            exit();
        }

        $categories = $this->Categories->getAll() ?? [];
        $suppliers  = $this->Suppliers->getAll() ?? [];
        $error      = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $imageName = $product->product_image;

            if (!empty($_FILES['product_image']['name'])) {
                $file      = $_FILES['product_image'];
                $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed   = ['jpg', 'jpeg', 'png', 'webp'];
                $uploadDir = UPLOAD_PATH;

                if (!in_array($ext, $allowed)) {
                    $error = "Invalid image format. Allowed: JPG, PNG, WEBP.";
                } elseif ($file['size'] > 2 * 1024 * 1024) {
                    $error = "Image must not exceed 2MB.";
                } else {
                    $imageName = uniqid('product_') . '.' . $ext;
                    move_uploaded_file($file['tmp_name'], $uploadDir . $imageName);
                }
            }

            if (!$error) {
                $productName = trim($_POST['product_name'] ?? '');
                $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
                $supplierId = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;

                if (empty($productName)) {
                    $error = "Product name is required.";
                } elseif (empty($categoryId)) {
                    $error = "Category is required.";
                } elseif (empty($supplierId)) {
                    $error = "Supplier is required.";
                } elseif ((float)($_POST['price'] ?? 0) < 0) {
                    $error = "Price cannot be negative.";
                } else {
                    $data = [
                        'product_name'  => $productName,
                        'category_id'   => $categoryId,
                        'supplier_id'   => $supplierId,
                        'unit'          => trim($_POST['unit'] ?? 'pcs'),
                        'description'   => trim($_POST['description'] ?? ''),
                        'price'         => (float)($_POST['price'] ?? 0),
                        'reorder_level' => (int)($_POST['reorder_level'] ?? 10),
                        'product_image' => $imageName,
                    ];

                    if ($this->Products->update($id, $data)) {
                        $_SESSION['flash_success'] = "Product updated successfully!";
                        header('Location: ' . BASE_URL . 'Products/index');
                        exit();
                    } else {
                        $error = "Failed to update product.";
                    }
                }
            }
        }

        View::setLayout('default');
        View::render('Products/edit', [
            'product'    => $product,
            'categories' => $categories,
            'suppliers'  => $suppliers,
            'error'      => $error,
            'old'        => $_POST ?: (array)$product,
        ]);
    }

    // -------------------------------------------------------
    // DELETE — soft delete lang
    // -------------------------------------------------------
    public function delete($id)
    {
        $this->requireAdmin();

        if ($this->Products->delete($id)) {
            $_SESSION['flash_success'] = "Product deleted successfully!";
        } else {
            $_SESSION['flash_error'] = "Failed to delete product.";
        }

        header('Location: ' . BASE_URL . 'Products/index');
        exit();
    }
}