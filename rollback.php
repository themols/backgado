<?php
require __DIR__ . '/app/bootstrap.php';

use App\Config\Database;

$capsule = Database::init();

$dir = __DIR__ . '/app/database/migrations';
$migrations = glob($dir . '/*.php');

// roda ao contrário
foreach (array_reverse($migrations) as $file) {
    $migrationName = basename($file);

    $migration = require $file;

    echo "Rollback: $migrationName\n";
    $migration->down();

    $capsule->table('migrations')
        ->where('migration', $migrationName)
        ->delete();
}
