<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TABLES = [
        'migrations',
        'users',
        'queues',
        'museum_ads',
        'jobs',
        'failed_jobs',
    ];

    public function up(): void
    {
        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach (self::TABLES as $table) {
            $idColumn = DB::selectOne(
                'SELECT EXTRA AS extra FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
                [$table, 'id'],
            );

            if (! $idColumn || str_contains(strtolower((string) $idColumn->extra), 'auto_increment')) {
                continue;
            }

            $this->rebuildTableWithAutoIncrement($table);
        }
    }

    private function rebuildTableWithAutoIncrement(string $table): void
    {
        $newTable = '__laravel_ai_new_'.$table;
        $backupTable = '__laravel_ai_old_'.$table;

        if ($this->tableExists($backupTable)) {
            throw new RuntimeException("Cannot repair `{$table}` while backup table `{$backupTable}` exists.");
        }

        DB::statement("DROP TABLE IF EXISTS `{$newTable}`");

        $definition = DB::selectOne("SHOW CREATE TABLE `{$table}`");
        $createSql = $definition->{'Create Table'} ?? null;

        if (! is_string($createSql)) {
            throw new RuntimeException("Cannot read the table definition for `{$table}`.");
        }

        $createSql = preg_replace(
            '/^CREATE TABLE\s+`'.preg_quote($table, '/').'`/i',
            "CREATE TABLE `{$newTable}`",
            $createSql,
            1,
            $tableReplacements,
        );

        if (! is_string($createSql) || $tableReplacements !== 1) {
            throw new RuntimeException("Cannot prepare the replacement definition for `{$table}`.");
        }

        $createSql = preg_replace_callback(
            '/^(\s*`id`\s+[^,\r\n]*?)(?=,)/mi',
            static fn (array $matches): string => preg_match('/\bAUTO_INCREMENT\b/i', $matches[1])
                ? rtrim($matches[1])
                : rtrim($matches[1]).' AUTO_INCREMENT',
            $createSql,
            1,
            $columnReplacements,
        );

        if (! is_string($createSql) || $columnReplacements !== 1) {
            throw new RuntimeException("Cannot prepare the auto-increment column for `{$table}`.");
        }

        DB::statement($createSql);
        DB::statement("INSERT INTO `{$newTable}` SELECT * FROM `{$table}`");

        if (DB::table($table)->count() !== DB::table($newTable)->count()) {
            throw new RuntimeException("Data verification failed while repairing `{$table}`.");
        }

        DB::statement("ALTER TABLE `{$newTable}` AUTO_INCREMENT = 0");
        DB::statement("RENAME TABLE `{$table}` TO `{$backupTable}`, `{$newTable}` TO `{$table}`");
        DB::statement("DROP TABLE `{$backupTable}`");
    }

    private function tableExists(string $table): bool
    {
        return DB::selectOne(
            'SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$table],
        ) !== null;
    }

    public function down(): void
    {
        // Keep the repaired schema; removing AUTO_INCREMENT would break inserts again.
    }
};
