<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ClearProducts extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'products:clear';
    protected $description = 'Truncates products and product_variants tables, then re-seeds.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        CLI::write('Clearing product_variants and products...', 'yellow');
        $db->query('SET FOREIGN_KEY_CHECKS=0');
        $db->query('TRUNCATE TABLE product_variants');
        $db->query('TRUNCATE TABLE products');
        $db->query('SET FOREIGN_KEY_CHECKS=1');
        CLI::write('Tables cleared!', 'green');

        CLI::write('Running ProductSeeder...', 'yellow');
        $seeder = \Config\Database::seeder();
        $seeder->call('ProductSeeder');
        CLI::write('Done! Products seeded without "Uniqlo" in names.', 'green');
    }
}
