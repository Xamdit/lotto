<?php
require 'app/vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => '/var/www/html/database.sqlite',
    'prefix'    => '',
]);
$capsule->setAsGlobal();

$tables = Capsule::connection()->select("SELECT name FROM sqlite_master WHERE type='table'");
foreach ($tables as $table) {
    echo "Table: " . $table->name . "\n";
    if ($table->name == 'tb_lotto_result') {
        $columns = Capsule::connection()->select("PRAGMA table_info(tb_lotto_result)");
        foreach ($columns as $column) {
            echo "  Column: " . $column->name . " (" . $column->type . ")\n";
        }
    }
}
