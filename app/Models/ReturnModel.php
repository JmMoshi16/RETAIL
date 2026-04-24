<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnModel extends Model
{
    protected $table         = 'returns';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['sale_id', 'quantity', 'reason', 'processed_by'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'sale_id'  => 'required|integer',
        'quantity' => 'required|integer|greater_than[0]',
    ];

    public function withDetails(): array
    {
        return $this->db->table('returns r')
            ->select('r.*, s.quantity AS sale_qty, s.total_price, p.product_name, v.size, v.color, u.fullname AS processed_by_name')
            ->join('sales s', 's.id = r.sale_id', 'left')
            ->join('product_variants v', 'v.id = s.variant_id', 'left')
            ->join('products p', 'p.id = v.product_id', 'left')
            ->join('users u', 'u.id = r.processed_by', 'left')
            ->orderBy('r.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
