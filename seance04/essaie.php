<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/autoload.php';

use App\Models\Equipement;

try {
    $test = Equipement::tous();
    print_r($test);
} catch (\Throwable $th) {
    echo $th->getMessage();
}