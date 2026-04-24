<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsActiveToUsers extends Migration
{
    public function up(): void
    {
        // Add is_active column — 1 = enabled, 0 = disabled
        $this->forge->addColumn('users', [
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
                'default'    => 1,
                'after'      => 'role_id',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('users', 'is_active');
    }
}
