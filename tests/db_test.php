<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $pdo = $app->make('db')->connection()->getPdo();
    echo "OK";
} catch (\Exception $e) {
    echo "ERR: " . $e->getMessage();
}
