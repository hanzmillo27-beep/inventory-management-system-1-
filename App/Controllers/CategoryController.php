<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Categories;

class CategoryController extends AppController
{
    protected $Categories;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Categories = new Categories();
    }

    public function index()
    {
        $this->requireViewerOrHigher();

        $categories = $this->Categories->getAll();

        View::setLayout('default');
        View::render('Category/index', [
            'categories' => $categories,
        ]);
    }

    public function add()
    {
        $this->requireAdmin();

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf(); // Validate CSRF token

            $name = trim($_POST['category_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($name)) {
                $error = "Category name is required.";
            } elseif ($this->Categories->nameExists($name)) {
                $error = "Category name already exists.";
            } else {
                if ($this->Categories->create(['category_name' => $name, 'description' => $desc])) {
                    $_SESSION['flash_success'] = "Category added successfully!";
                    header('Location: ' . BASE_URL . 'Category');
                    exit();
                } else {
                    $error = "Failed to add category. Please try again.";
                }
            }
        }

        View::setLayout('default');
        View::render('Category/add', [
            'error' => $error,
            'old'   => $_POST,
        ]);
    }

    public function edit($id = null)
    {
        $this->requireAdmin();

        $category = $this->Categories->getById($id);

        if (!$category) {
            $_SESSION['flash_error'] = "Category not found.";
            header('Location: ' . BASE_URL . 'Category');
            exit();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf(); // Validate CSRF token

            $name = trim($_POST['category_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($name)) {
                $error = "Category name is required.";
            } elseif ($this->Categories->nameExists($name, $id)) {
                $error = "Category name already exists.";
            } else {
                if ($this->Categories->update($id, ['category_name' => $name, 'description' => $desc])) {
                    $_SESSION['flash_success'] = "Category updated successfully!";
                    header('Location: ' . BASE_URL . 'Category');
                    exit();
                } else {
                    $error = "Failed to update category.";
                }
            }
        }

        View::setLayout('default');
        View::render('Category/edit', [
            'category' => $category,
            'error'    => $error,
            'old'      => $_POST ?: (array)$category,
        ]);
    }

    public function delete($id = null)
    {
        $this->requireAdmin();

        if ($this->Categories->delete($id)) {
            $_SESSION['flash_success'] = "Category deleted successfully!";
        } else {
            $_SESSION['flash_error'] = "Failed to delete category. It may be used by existing products.";
        }

        header('Location: ' . BASE_URL . 'Category');
        exit();
    }
}