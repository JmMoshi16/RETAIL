<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table         = 'sales';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['variant_id', 'quantity', 'unit_price', 'total_price', 'sold_by', 'note'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'variant_id' => 'required|integer',
        'quantity'   => 'required|integer|greater_than[0]',
        'unit_price' => 'required|decimal|greater_than_equal_to[0]',
    ];

    /** Return sales with product and variant info joined. */
    public function withDetails(): array
    {
        return $this->db->table('sales s')
            ->select('s.*, p.product_name, p.sku, v.size, v.color, u.fullname AS sold_by_name')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->join('users u', 'u.id = s.sold_by', 'left')
            ->orderBy('s.created_at', 'DESC')
            ->get()->getResultArray();
    }

    public function paginateWithDetails(int $perPage = 10): array
    {
        $total = $this->db->table('sales')->countAllResults();
        $page  = (int) ($_GET['page'] ?? 1);
        $offset = ($page - 1) * $perPage;

        $rows = $this->db->table('sales s')
            ->select('s.*, p.product_name, p.sku, v.size, v.color, u.fullname AS sold_by_name')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->join('users u', 'u.id = s.sold_by', 'left')
            ->orderBy('s.created_at', 'DESC')
            ->limit($perPage, $offset)
            ->get()->getResultArray();

        return ['data' => $rows, 'total' => $total, 'per_page' => $perPage, 'page' => $page];
    }
}
