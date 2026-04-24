<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * UserSeeder — 3 demo accounts, one per role.
 * Password for all: Password1
 *
 * | Role       | Email                   | Password  |
 * |------------|-------------------------|-----------|
 * | superadmin | admin@threadhub.com     | Password1 |
 * | manager    | manager@threadhub.com   | Password1 |
 * | staff      | staff@threadhub.com     | Password1 |
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash('Password1', PASSWORD_DEFAULT);

        $getRoleId = function (string $slug): ?int {
            $row = $this->db->table('roles')->where('name', $slug)->get()->getRowArray();
            return $row ? (int) $row['id'] : null;
        };

        $this->db->table('users')->insertBatch([
            ['fullname' => 'Super Admin',    'username' => 'admin@threadhub.com',   'password' => $hash, 'role' => 1, 'role_id' => $getRoleId('superadmin'), 'created_at' => $now, 'updated_at' => $now],
            ['fullname' => 'Store Manager',  'username' => 'manager@threadhub.com', 'password' => $hash, 'role' => 1, 'role_id' => $getRoleId('manager'),    'created_at' => $now, 'updated_at' => $now],
            ['fullname' => 'Sales Staff',    'username' => 'staff@threadhub.com',   'password' => $hash, 'role' => 1, 'role_id' => $getRoleId('staff'),       'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
