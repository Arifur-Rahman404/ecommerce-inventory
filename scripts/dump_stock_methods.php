<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/Services/StockService.php';

print_r(get_class_methods(App\Services\StockService::class));
