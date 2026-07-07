<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES');

echo "Reparando propiedades de AUTO_INCREMENT en la base de datos...\n";

foreach ($tables as $tableInfo) {
    $table = array_values((array)$tableInfo)[0];
    try {
        $columns = DB::select("SHOW COLUMNS FROM `$table` WHERE Field = 'id'");
        if (count($columns) > 0) {
            $type = $columns[0]->Type;
            DB::statement("ALTER TABLE `$table` MODIFY `id` $type NOT NULL AUTO_INCREMENT");
            echo "Añadido AUTO_INCREMENT a la tabla: $table\n";
        }
    } catch (\Exception $e) {
        // Ignorar errores menores
    }
}
echo "¡Reparación completada!\n";
