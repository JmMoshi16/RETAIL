<?php

namespace App\Controllers;

use App\Models\SaleModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;

class SaleController extends BaseController
{
    protected SaleModel           $saleModel;
    protected ProductModel        $productModel;
    protected ProductVariantModel $variantModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->saleModel    = new SaleModel();
        $this->productModel = new ProductModel();
        $this->variantModel = new ProductVariantModel();
    }

    /** GET /sales */
    public function index()
    {
        $db     = \Config\Database::connect();
        $result = $this->saleModel->paginateWithDetails(10);

        // ── Aggregate stats ──────────────────────────────────────────
        $totalRevenue = (float)($db->table('sales')->selectSum('total_price')->get()->getRowArray()['total_price'] ?? 0);
        $totalOrders  = $db->table('sales')->countAll();

        $today        = date('Y-m-d');
        $thisMonth    = date('Y-m');

        $todayRevenue = (float)($db->table('sales')
            ->selectSum('total_price')
            ->where('DATE(created_at)', $today)
            ->get()->getRowArray()['total_price'] ?? 0);

        $monthRevenue = (float)($db->table('sales')
            ->selectSum('total_price')
            ->where('DATE_FORMAT(created_at, "%Y-%m")', $thisMonth)
            ->get()->getRowArray()['total_price'] ?? 0);

        $prevMonth    = date('Y-m', strtotime('-1 month'));
        $prevRevenue  = (float)($db->table('sales')
            ->selectSum('total_price')
            ->where('DATE_FORMAT(created_at, "%Y-%m")', $prevMonth)
            ->get()->getRowArray()['total_price'] ?? 0);

        $todayOrders  = $db->table('sales')->where('DATE(created_at)', $today)->countAllResults();
        $monthOrders  = $db->table('sales')->where('DATE_FORMAT(created_at, "%Y-%m")', $thisMonth)->countAllResults();

        // ── Best selling products ────────────────────────────────────
        $bestSellers = $db->table('sales s')
            ->select('p.product_name, p.image, p.id as product_id, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->groupBy('p.id')
            ->orderBy('total_sold', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ── Daily bar chart data (last 30 days) ──────────────────────
        $dailyData = [];
        for ($i = 29; $i >= 0; $i--) {
            $day   = date('Y-m-d', strtotime("-$i days"));
            $label = date('d', strtotime("-$i days"));
            $amt   = (float)($db->table('sales')
                ->selectSum('total_price')
                ->where('DATE(created_at)', $day)
                ->get()->getRowArray()['total_price'] ?? 0);
            $dailyData[] = ['label' => $label, 'amount' => $amt];
        }

        // ── Order status counters ────────────────────────────────────
        $newOrders       = $todayOrders;
        $completedOrders = $totalOrders;
        $returnsCount    = $db->table('returns')->countAll();

        return view('sales/index', array_merge($this->data, [
            'title'        => 'Sales',
            'sales'        => $result['data'],
            'total'        => $result['total'],
            'perPage'      => $result['per_page'],
            'page'         => $result['page'],
            // stats
            'totalRevenue' => $totalRevenue,
            'totalOrders'  => $totalOrders,
            'todayRevenue' => $todayRevenue,
            'monthRevenue' => $monthRevenue,
            'prevRevenue'  => $prevRevenue,
            'todayOrders'  => $todayOrders,
            'monthOrders'  => $monthOrders,
            // chart
            'dailyData'    => $dailyData,
            // tables
            'bestSellers'  => $bestSellers,
            // counters
            'newOrders'    => $newOrders,
            'completedOrders' => $completedOrders,
            'returnsCount' => $returnsCount,
        ]));
    }

    /** GET /sales/create */
    public function create()
    {
        $products = $this->productModel->where('is_active', 1)->findAll();

        $variantsByProduct = [];
        foreach ($products as $p) {
            $variantsByProduct[$p['id']] = $this->variantModel->byProduct($p['id']);
        }

        return view('sales/create', array_merge($this->data, [
            'title'             => 'Record Sale',
            'products'          => $products,
            'variantsByProduct' => $variantsByProduct,
        ]));
    }

    /** POST /sales/store */
    public function store()
    {
        $variantId = (int) $this->request->getPost('variant_id');
        $quantity  = (int) $this->request->getPost('quantity');

        $variant = $this->variantModel->find($variantId);
        if (! $variant) {
            session()->setFlashdata('notif_error', 'Variant not found.');
            return redirect()->back();
        }

        if ($variant['stock'] < $quantity) {
            session()->setFlashdata('notif_error', "Insufficient stock. Available: {$variant['stock']}");
            return redirect()->back()->withInput();
        }

        $unitPrice  = (float) $variant['price'];
        $totalPrice = $unitPrice * $quantity;

        $this->db->transBegin();

        $this->saleModel->insert([
            'variant_id'  => $variantId,
            'quantity'    => $quantity,
            'unit_price'  => $unitPrice,
            'total_price' => $totalPrice,
            'sold_by'     => session('user')['id'],
            'note'        => $this->request->getPost('note'),
        ]);

        $this->variantModel->update($variantId, ['stock' => $variant['stock'] - $quantity]);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            session()->setFlashdata('notif_error', 'Failed to record sale.');
        } else {
            $this->db->transCommit();
            session()->setFlashdata('notif_success', "Sale recorded. Total: ₱" . number_format($totalPrice, 2));
        }

        return redirect()->to('/sales');
    }
}
