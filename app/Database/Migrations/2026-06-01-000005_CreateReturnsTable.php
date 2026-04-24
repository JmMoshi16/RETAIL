<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReturnsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'sale_id'     => ['type' => 'INT', 'unsigned' => true],
            'quantity'    => ['type' => 'INT', 'default' => 1],
            'reason'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'processed_by'=> ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('sale_id', 'sales', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('processed_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('returns', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('returns');
    }
}
