<?php

namespace App\Controllers;

use App\Models\ReturnModel;
use App\Models\SaleModel;
use App\Models\ProductVariantModel;

class ReturnController extends BaseController
{
    protected ReturnModel         $returnModel;
    protected SaleModel           $saleModel;
    protected ProductVariantModel $variantModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->returnModel  = new ReturnModel();
        $this->saleModel    = new SaleModel();
        $this->variantModel = new ProductVariantModel();
    }

    /** GET /returns */
    public function index()
    {
        $db      = \Config\Database::connect();
        $returns = $this->returnModel->withDetails();

        $totalReturns = count($returns);

        $refundValue = (float)($db->table('returns r')
            ->select('SUM(r.quantity * s.unit_price) AS refund_total')
            ->join('sales s', 's.id = r.sale_id', 'left')
            ->get()->getRowArray()['refund_total'] ?? 0);

        $todayReturns = $db->table('returns')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults();

        $monthReturns = $db->table('returns')
            ->where('DATE_FORMAT(created_at, "%Y-%m")', date('Y-m'))
            ->countAllResults();

        $topReasonRow = $db->table('returns')
            ->select('reason, COUNT(*) as cnt')
            ->groupBy('reason')
            ->orderBy('cnt', 'DESC')
            ->limit(1)
            ->get()->getRowArray();
        $topReason = $topReasonRow['reason'] ?? '—';

        $reasonBreakdown = $db->table('returns')
            ->select('reason, COUNT(*) as cnt')
            ->groupBy('reason')
            ->orderBy('cnt', 'DESC')
            ->get()->getResultArray();

        $stockRestored = (int)($db->table('returns')->selectSum('quantity')->get()->getRowArray()['quantity'] ?? 0);

        $monthlyReturns = [];
        for ($i = 11; $i >= 0; $i--) {
            $m   = date('Y-m', strtotime("-$i months"));
            $lbl = date('M', strtotime("-$i months"));
            $cnt = $db->table('returns')
                ->where('DATE_FORMAT(created_at, "%Y-%m")', $m)
                ->countAllResults();
            $monthlyReturns[] = ['label' => $lbl, 'count' => $cnt];
        }

        return view('returns/index', array_merge($this->data, [
            'title'           => 'Returns',
            'returns'         => $returns,
            'totalReturns'    => $totalReturns,
            'refundValue'     => $refundValue,
            'todayReturns'    => $todayReturns,
            'monthReturns'    => $monthReturns,
            'topReason'       => $topReason,
            'stockRestored'   => $stockRestored,
            'reasonBreakdown' => $reasonBreakdown,
            'monthlyReturns'  => $monthlyReturns,
        ]));
    }

    /** GET /returns/create */
    public function create()
    {
        return view('returns/create', array_merge($this->data, [
            'title' => 'Process Return',
            'sales' => $this->saleModel->withDetails(),
        ]));
    }

    /** POST /returns/store */
    public function store()
    {
        $saleId   = (int) $this->request->getPost('sale_id');
        $quantity = (int) $this->request->getPost('quantity');
        $reason   = trim((string) $this->request->getPost('reason'));

        // ── Validate inputs ──────────────────────────────────────────
        if ($saleId <= 0 || $quantity <= 0 || $reason === '') {
            session()->setFlashdata('notif_error', 'Please fill in all required fields.');
            return redirect()->back()->withInput();
        }

        // ── Fetch sale with variant_id via explicit join ──────────────
        $sale = $this->db->table('sales s')
            ->select('s.*, v.id AS variant_id, v.stock AS variant_stock')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->where('s.id', $saleId)
            ->get()->getRowArray();

        if (! $sale) {
            session()->setFlashdata('notif_error', 'Sale record not found.');
            return redirect()->back()->withInput();
        }

        if ($quantity > (int) $sale['quantity']) {
            session()->setFlashdata('notif_error', "Cannot return more than the sold quantity ({$sale['quantity']} units).");
            return redirect()->back()->withInput();
        }

        // ── Transactional insert + stock restore ─────────────────────
        $this->db->transStart();

        $this->returnModel->insert([
            'sale_id'      => $saleId,
            'quantity'     => $quantity,
            'reason'       => $reason,
            'processed_by' => session('user')['id'] ?? null,
        ]);

        // Restore stock to the variant
        if (! empty($sale['variant_id'])) {
            $this->db->table('product_variants')
                ->where('id', (int) $sale['variant_id'])
                ->set('stock', 'stock + ' . (int) $quantity, false)
                ->update();
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            session()->setFlashdata('notif_error', 'Database error — failed to process return. Please try again.');
        } else {
            session()->setFlashdata('notif_success', "Return processed successfully. {$quantity} unit(s) restored to stock.");
        }

        return redirect()->to(base_url('returns'));
    }
}
