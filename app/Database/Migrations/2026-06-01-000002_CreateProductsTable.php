<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'sku'          => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'brand'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'base_price'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('products');
    }
}
