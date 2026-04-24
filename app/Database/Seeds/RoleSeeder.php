<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('roles')->truncate();

        $this->db->table('roles')->insertBatch([
            ['name' => 'superadmin', 'label' => 'Super Administrator', 'description' => 'Full system access: roles, users, products, sales, returns, and API.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'manager',    'label' => 'Store Manager',        'description' => 'Manage products, variants, sales, and returns. View all reports.',   'created_at' => $now, 'updated_at' => $now],
            ['name' => 'staff',      'label' => 'Sales Staff',          'description' => 'Record sales, process returns, and view own product catalog.',        'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
