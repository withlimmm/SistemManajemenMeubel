<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$woods = App\Models\MstProduk::select('kualitas_kayu')->distinct()->pluck('kualitas_kayu');
print_r($woods->toArray());
