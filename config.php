<?php
$database = [
    'host' => '127.0.0.1',
    'port' => 3306,
    'user' => 'root',
    'password' => '',
    'name' => 'ai_slop_shop',
];

$localConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'config.local.php';

if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;

    if (!is_array($localConfig)) {
        throw new RuntimeException('config.local.php debe devolver un arreglo de configuración.');
    }

    $database = array_replace($database, $localConfig);
}

return $database;
