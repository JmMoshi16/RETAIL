<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSalesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'variant_id'  => ['type' => 'INT', 'unsigned' => true],
            'quantity'    => ['type' => 'INT', 'default' => 1],
            'unit_price'  => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'total_price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'sold_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'note'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('variant_id', 'product_variants', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('sold_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('sales', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('sales');
    }
}
