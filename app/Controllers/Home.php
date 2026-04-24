<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\ReturnModel;

class Home extends BaseController
{
    public function index(): string
    {
        $db           = \Config\Database::connect();
        $productModel = new ProductModel();
        $saleModel    = new SaleModel();
        $returnModel  = new ReturnModel();

        $totalProducts = $productModel->countAll();
        $totalSales    = $db->table('sales')->selectSum('total_price')->get()->getRowArray()['total_price'] ?? 0;
        $totalReturns  = $returnModel->countAll();
        $totalOrders   = $db->table('sales')->countAll();
        $lowStock      = $db->table('product_variants')->where('stock <', 5)->countAllResults();

        // Recent 5 sales for table
        $recentSales = $db->table('sales s')
            ->select('s.id, s.quantity, s.unit_price, s.total_price, s.created_at, p.product_name, p.image, p.base_price, v.size, v.color, v.stock')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->orderBy('s.created_at', 'DESC')
            ->limit(8)
            ->get()->getResultArray();

        // Monthly sales for bar chart (last 12 months)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $label = date('M', strtotime("-$i months"));
            $amount = $db->table('sales')
                ->selectSum('total_price')
                ->where('DATE_FORMAT(created_at, "%Y-%m")', $month)
                ->get()->getRowArray()['total_price'] ?? 0;
            $returns = $db->table('returns')
                ->where('DATE_FORMAT(created_at, "%Y-%m")', $month)
                ->countAllResults();
            $monthlyData[] = ['label' => $label, 'sales' => (float)$amount, 'returns' => (int)$returns];
        }

        // Category breakdown
        $categories = $db->table('products')
            ->select('category, COUNT(*) as cnt')
            ->groupBy('category')
            ->orderBy('cnt', 'DESC')
            ->limit(4)
            ->get()->getResultArray();

        // Top products for the product sales table (with totals)
        $productSales = $db->table('sales s')
            ->select('p.product_name, p.image, p.base_price, v.size, v.color, v.stock, SUM(s.quantity) as items_sold, MAX(v.price) as new_price')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->groupBy('p.id, v.id')
            ->orderBy('items_sold', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('pages/commons/dashboard', array_merge($this->data, [
            'title'        => 'Dashboard',
            'totalProducts'=> $totalProducts,
            'totalSales'   => $totalSales,
            'totalReturns' => $totalReturns,
            'totalOrders'  => $totalOrders,
            'lowStock'     => $lowStock,
            'recentSales'  => $recentSales,
            'monthlyData'  => $monthlyData,
            'categories'   => $categories,
            'productSales' => $productSales,
        ]));
    }
}
