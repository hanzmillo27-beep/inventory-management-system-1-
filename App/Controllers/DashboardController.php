<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Products;
use App\Models\Categories;
use App\Models\Suppliers;
use App\Models\StockMovements;

class DashboardController extends AppController
{

    protected $Products;
    protected $Categories;
    protected $Suppliers;
    protected $StockMovements;
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->Products       = new Products();
        $this->Categories     = new Categories();
        $this->Suppliers      = new Suppliers();
        $this->StockMovements = new StockMovements();
    }

    public function index()
    {

        $this->requireViewerOrHigher();

        // Total products
        $total_products = $this->Products->countAll();

        // Low stock count (including stock = 0)
        $low_stock_count = $this->Products->getLowStockCount(10);

        // Top 5 low stock items for dashboard list
        $low_stock_list = $this->Products->getLowStockList(5, 10);

        // Total inventory value
        $total_stock_value = $this->Products->getTotalStockValue();

        // recent 10 stock movements (actual data)
        $recent_activity = $this->StockMovements->getRecent(10);

        // Additional stats
        $out_of_stock = $this->Products->getLowStockCount(0); // Products with 0 stock

        // Total categories
        $total_categories = $this->Categories->countAllCategories(); 


        $total_suppliers = $this->Suppliers->countAllSuppliers();

        $data = [
            'total_products'    => $total_products,
            'low_stock_items'   => $low_stock_count,
            'low_stock_list'    => $low_stock_list,
            'total_stock_value' => number_format($total_stock_value, 2),
            'recent_activity'   => $recent_activity,
            'user_role'         => $_SESSION['role'] ?? 'Unknown',
            'username'          => $_SESSION['username'] ?? 'Guest',
            'out_of_stock'      => $out_of_stock,
            'total_categories'  => $total_categories,
            'total_suppliers'   => $total_suppliers,
        ];

        View::setLayout('default');
        View::render('Dashboard/index', $data);
    }
}