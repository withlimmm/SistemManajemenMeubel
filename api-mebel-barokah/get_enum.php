<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$enum = DB::select("DESCRIBE trx_pesanan status_pembayaran");
print_r($enum);
