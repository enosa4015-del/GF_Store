<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$repo = new App\Repositories\OrderRepository();
$best = $repo->getBestSellingProducts(5);
foreach ($best as $p) {
    echo $p->id . " - " . $p->name . " : " . $p->total_sold . "\n";
}
