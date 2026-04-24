<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVariantModel extends Model
{
    protected $table         = 'product_variants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id', 'size', 'color', 'stock', 'price'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'product_id' => 'required|integer',
        'size'       => 'required|max_length[20]',
        'color'      => 'required|max_length[50]',
        'stock'      => 'required|integer|greater_than_equal_to[0]',
        'price'      => 'required|decimal|greater_than_equal_to[0]',
    ];

    public function byProduct(int $productId): array
    {
        return $this->where('product_id', $productId)->findAll();
    }
}
