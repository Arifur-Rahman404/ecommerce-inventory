<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Methods on StockService:\n";
print_r(get_class_methods(App\Services\StockService::class));

$p = App\Models\Product::first();
if (! $p) {
    echo "No product found\n";
    exit(0);
}

$service = new App\Services\StockService();
if (! method_exists($service, 'decrement')) {
    echo "decrement() not found on service\n";
    exit(1);
}

$service->decrement($p, 1);
echo "After decrement, quantity: " . $p->fresh()->quantity . "\n";
