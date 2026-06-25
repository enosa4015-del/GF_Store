<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$pdo = DB::connection()->getPdo();
// show columns of admin_actions
$cols = DB::select("SHOW COLUMNS FROM admin_actions");
echo "admin_actions columns:\n";
foreach ($cols as $c) echo $c->Field . "\n";
$cakes = DB::table('cakes')->count();
$actions = DB::table('admin_actions')->count();
echo "cakes: $cakes\nadmin_actions: $actions\n";
