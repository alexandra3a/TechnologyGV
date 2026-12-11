<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$db = Illuminate\Support\Facades\DB::connection();
$identity = (array) $db->selectOne('SELECT current_database() AS database, current_schema() AS schema');
$tables = $db->select("SELECT tablename FROM pg_tables WHERE schemaname = ? ORDER BY tablename", ['system']);
$total = 0;
$counts = [];
foreach ($tables as $row) {
    $table = $row->tablename;
    if (! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
        throw new RuntimeException('Unexpected table identifier.');
    }
    $count = (int) $db->selectOne('SELECT COUNT(*) AS n FROM "system"."'.$table.'"')->n;
    $counts[$table] = $count;
    $total += $count;
}
echo 'database='.$identity['database'].PHP_EOL;
echo 'schema='.$identity['schema'].PHP_EOL;
echo 'tables='.count($tables).PHP_EOL;
echo 'total_rows='.$total.PHP_EOL;
foreach ($counts as $table => $count) echo $table.'='.$count.PHP_EOL;
