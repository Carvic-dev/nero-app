<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

$sql = file_get_contents(__DIR__ . '/schema.sql');

if ($sql === false) {
    fwrite(STDERR, "Não foi possível ler database/schema.sql\n");
    exit(1);
}

try {
    Database::connection()->exec($sql);
    echo "Schema aplicado com sucesso.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro ao aplicar o schema: ' . $e->getMessage() . "\n");
    exit(1);
}
