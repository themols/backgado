<?php
require __DIR__ . '/app/bootstrap.php';

use App\Config\Database;

$capsule = Database::init();
$schema = $capsule->schema();

// cria tabela migrations se não existir
if (!$schema->hasTable('migrations')) {
    $schema->create('migrations', function ($table) {
        $table->increments('id');
        $table->string('migration')->unique();
        $table->timestamp('ran_at')->useCurrent();
    });
}

$dir = __DIR__ . '/app/database/migrations';
$migrations = glob($dir . '/*.php');

foreach ($migrations as $file) {
    $migrationName = basename($file);

    // já executada?
    $alreadyRan = $capsule->table('migrations')
        ->where('migration', $migrationName)
        ->exists();

    if ($alreadyRan) {
        echo "Skipping (já executada): $migrationName\n";
        continue;
    }

    $migration = require $file;
    echo "Running migration: $migrationName\n";
    $migration->up();

    // salva no log
    $capsule->table('migrations')->insert([
        'migration' => $migrationName,
    ]);
}
