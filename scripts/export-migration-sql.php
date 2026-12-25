<?php

use Illuminate\Support\Facades\DB;

require dirname(__DIR__).'/vendor/autoload.php';

$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$files = array_slice($argv, 1);

if ($files === []) {
    fwrite(STDERR, "Pass one or more new migration paths.\n");
    exit(1);
}

echo "-- Generated migration SQL; import into the existing application database.\n";
echo "SET @lifeclinic_migration_batch := (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);\n\n";

foreach ($files as $file) {
    $path = realpath(dirname(__DIR__).'/'.$file);
    $migrationDirectory = realpath(dirname(__DIR__).'/database/migrations');

    if ($path === false || $migrationDirectory === false || ! str_starts_with($path, $migrationDirectory.'/')) {
        throw new RuntimeException("Invalid migration path: {$file}");
    }

    $migrationName = basename($path, '.php');

    if (! preg_match('/^\d{4}_\d{2}_\d{2}_\d{6}_[a-zA-Z0-9_]+$/', $migrationName)) {
        throw new RuntimeException("Invalid migration filename: {$migrationName}");
    }

    $migration = require $path;

    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException("Migration does not return an object with an up() method: {$migrationName}");
    }

    $queries = DB::connection('mysql')->pretend(static function () use ($migration): void {
        $migration->up();
    });

    echo "-- Migration: {$migrationName}\n";

    foreach ($queries as $query) {
        if ($query['bindings'] !== []) {
            throw new RuntimeException("Migration contains bound values; cannot safely export {$migrationName} as SQL.");
        }

        echo rtrim($query['query'], " \t\n\r\0\x0B;").";\n";
    }

    echo "INSERT INTO `migrations` (`migration`, `batch`) VALUES (";
    echo DB::connection('mysql')->getPdo()->quote($migrationName);
    echo ", @lifeclinic_migration_batch);".PHP_EOL.PHP_EOL;
}
