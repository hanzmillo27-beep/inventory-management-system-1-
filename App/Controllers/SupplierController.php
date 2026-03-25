<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Suppliers;

class SupplierController extends AppController
{
    protected $Suppliers;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Suppliers = new Suppliers();
    }

    public function index()
    {
        $this->requireViewerOrHigher();

        $suppliers = $this->Suppliers->getAll();

        View::setLayout('default');
        View::render('Supplier/index', [
            'suppliers' => $suppliers,
            'title'     => 'Suppliers',
        ]);
    }

    public function add()
    {
        $this->requireAdmin();

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf(); // Validate CSRF token
            $name    = trim($_POST['supplier_name'] ?? '');
            $contact = trim($_POST['contact_person'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $phone   = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if (empty($name)) {
                $error = "Supplier name is required.";
            } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif ($this->Suppliers->nameExists($name)) {
                $error = "Supplier name already exists.";
            } else {
                $data = [
                    'supplier_name'  => $name,
                    'contact_person' => $contact,
                    'email'          => $email,
                    'phone'          => $phone,
                    'address'        => $address,
                ];

                if ($this->Suppliers->create($data)) {
                    $_SESSION['flash_success'] = "Supplier added successfully!";
                    header('Location: ' . BASE_URL . 'Supplier');
                    exit();
                } else {
                    $error = "Failed to add supplier. Please try again.";
                }
            }
        }

        View::setLayout('default');
        View::render('Supplier/add', [
            'error' => $error,
            'old'   => $_POST
        ]);
    }

    public function edit($id = null)
    {
        $this->requireAdmin();

        $supplier = $this->Suppliers->getById($id);

        if (!$supplier) {
            $_SESSION['flash_error'] = "Supplier not found.";
            header('Location: ' . BASE_URL . 'Supplier');
            exit();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf(); // Validate CSRF token
            $name    = trim($_POST['supplier_name'] ?? '');
            $contact = trim($_POST['contact_person'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $phone   = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if (empty($name)) {
                $error = "Supplier name is required.";
            } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif ($this->Suppliers->nameExists($name, $id)) {
                $error = "Supplier name already exists.";
            } else {
                $data = [
                    'supplier_name'  => $name,
                    'contact_person' => $contact,
                    'email'          => $email,
                    'phone'          => $phone,
                    'address'        => $address,
                ];

                if ($this->Suppliers->update($id, $data)) {
                    $_SESSION['flash_success'] = "Supplier updated successfully!";
                    header('Location: ' . BASE_URL . 'Supplier');
                    exit();
                } else {
                    $error = "Failed to update supplier.";
                }
            }
        }

        View::setLayout('default');
        View::render('Supplier/edit', [
            'supplier' => $supplier,
            'error'    => $error,
            'old'      => $_POST ?: (array)$supplier
        ]);
    }

    public function delete($id = null)
    {
        $this->requireAdmin();

        if ($this->Suppliers->delete($id)) {
            $_SESSION['flash_success'] = "Supplier deleted successfully!";
        } else {
            $_SESSION['flash_error'] = "Failed to delete supplier. It may be linked to existing products or orders.";
        }

        header('Location: ' . BASE_URL . 'Supplier');
        exit();
    }
}