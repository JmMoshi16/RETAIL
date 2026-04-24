<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_name', 'sku', 'category', 'brand', 'description', 'base_price', 'image', 'is_active'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'product_name' => 'required|min_length[2]|max_length[150]',
        'sku'          => 'required|min_length[2]|max_length[80]|is_unique[products.sku,id,{id}]',
        'category'     => 'required|min_length[2]|max_length[80]',
        'base_price'   => 'required|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'product_name' => ['required' => 'Product name is required.'],
        'sku'          => ['required' => 'SKU is required.', 'is_unique' => 'SKU already exists.'],
        'category'     => ['required' => 'Category is required.'],
        'base_price'   => ['required' => 'Base price is required.', 'decimal' => 'Must be a valid price.'],
    ];

    /** Return products with total stock summed from variants. */
    public function withStock(): array
    {
        return $this->db->table('products p')
            ->select('p.*, COALESCE(SUM(v.stock), 0) AS total_stock')
            ->join('product_variants v', 'v.product_id = p.id', 'left')
            ->groupBy('p.id')
            ->orderBy('p.product_name', 'ASC')
            ->get()->getResultArray();
    }

    /** Return one product with its variants. */
    public function withVariants(int $id): ?array
    {
        $product = $this->find($id);
        if (! $product) return null;

        $product['variants'] = db_connect()->table('product_variants')
            ->where('product_id', $id)
            ->get()->getResultArray();

        return $product;
    }
}
