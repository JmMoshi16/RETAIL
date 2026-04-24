<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $products = [
            ['product_name' => 'Crew Neck Short Sleeve T-Shirt',          'sku' => 'THB-CRT-001', 'category' => 'T-Shirts',       'brand' => 'ThreadHub', 'description' => 'Essential crew neck short sleeve t-shirt in a clean everyday fit.',    'base_price' => 590.00,  'image' => 'Crew Neck Short Sleeve T-Shirt.png',           'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Miracle Air Blazer',                       'sku' => 'THB-MAB-002', 'category' => 'Blazers',        'brand' => 'ThreadHub', 'description' => 'Ultra-lightweight miracle air blazer with a refined silhouette.',      'base_price' => 3990.00, 'image' => 'Miracle Air Blazer.png',                       'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'PUFFTECH Jacket',                          'sku' => 'THB-PTJ-003', 'category' => 'Down Jackets',   'brand' => 'ThreadHub', 'description' => 'Warm and lightweight PUFFTECH insulated jacket for cold weather.',     'base_price' => 4990.00, 'image' => 'PUFFTECH Jacket.png',                          'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Stretch Easy Ankle Pants',                 'sku' => 'THB-SAP-004', 'category' => 'Pants',          'brand' => 'ThreadHub', 'description' => 'Comfortable stretch pants with an easy fit and ankle length cut.',    'base_price' => 1290.00, 'image' => 'Stretch Easy Ankle Pants.png',                 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Sweat Curved Pants',                       'sku' => 'THB-SCP-005', 'category' => 'Sweatpants',     'brand' => 'ThreadHub', 'description' => 'Curved-hem sweatpants with a relaxed tapered silhouette.',             'base_price' => 1190.00, 'image' => 'Sweat Curved Pants.png',                       'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Sweat Wide Shorts',                        'sku' => 'THB-SWS-006', 'category' => 'Shorts',         'brand' => 'ThreadHub', 'description' => 'Wide-cut sweat shorts for casual everyday wear.',                      'base_price' => 990.00,  'image' => 'Sweat Wide Shorts.png',                        'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Utility Jacket',                           'sku' => 'THB-UTJ-007', 'category' => 'Utility Jackets','brand' => 'ThreadHub', 'description' => 'Functional utility jacket with multiple pockets and a relaxed fit.',  'base_price' => 2490.00, 'image' => 'Utility Jacket.png',                           'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Washable Milano Ribbed Crew Neck Sweater', 'sku' => 'THB-MRS-008', 'category' => 'Sweaters',       'brand' => 'ThreadHub', 'description' => 'Machine washable Milano ribbed crew neck sweater in a classic cut.',  'base_price' => 1990.00, 'image' => 'Washable Milano Ribbed Crew Neck Sweater.png', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Zip Up Short Blouson',                     'sku' => 'THB-ZUB-009', 'category' => 'Blouson Jackets','brand' => 'ThreadHub', 'description' => 'Sporty zip-up short blouson jacket with a clean minimal design.',     'base_price' => 2990.00, 'image' => 'Zip Up Short Blouson.png',                     'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('products')->insertBatch($products);

        // Variants per product
        $variants = [];
        $sizes  = ['S', 'M', 'L', 'XL'];
        $colors = [
            'THB-CRT-001' => ['White', 'Black', 'Navy', 'Beige'],
            'THB-MAB-002' => ['Black', 'Navy', 'Charcoal', 'Beige'],
            'THB-PTJ-003' => ['Black', 'Navy', 'Olive', 'Red'],
            'THB-SAP-004' => ['Black', 'Navy', 'Beige', 'Olive'],
            'THB-SCP-005' => ['Black', 'Gray', 'Navy', 'Beige'],
            'THB-SWS-006' => ['Black', 'Gray', 'Navy', 'Olive'],
            'THB-UTJ-007' => ['Olive', 'Black', 'Khaki', 'Navy'],
            'THB-MRS-008' => ['Beige', 'Black', 'Navy', 'White'],
            'THB-ZUB-009' => ['Black', 'Navy', 'Olive', 'Gray'],
        ];

        foreach ($products as $p) {
            $row = $this->db->table('products')->where('sku', $p['sku'])->get()->getRowArray();
            if (! $row) continue;

            foreach ($sizes as $size) {
                foreach ($colors[$p['sku']] as $color) {
                    $variants[] = [
                        'product_id' => $row['id'],
                        'size'       => $size,
                        'color'      => $color,
                        'stock'      => rand(5, 50),
                        'price'      => $p['base_price'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        $this->db->table('product_variants')->insertBatch($variants);
    }
}
