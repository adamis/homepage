<?php
/**
 * Configuração de conexão com o banco de dados MySQL
 * Credenciais carregadas de config/env.php (não versionado)
 */

function _homepage_loadEnv(): array {
    $path = __DIR__ . '/env.php';
    if (!file_exists($path)) {
        $example = __DIR__ . '/env.example.php';
        die(
            "<h2>Configuração ausente</h2>" .
            "<p>O arquivo <code>config/env.php</code> não foi encontrado.</p>" .
            "<p>Copie <code>config/env.example.php</code> para <code>config/env.php</code> e preencha com suas credenciais.</p>"
        );
    }
    return require $path;
}

function _homepage_isLocalEnvironment(): bool {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $serverAddr = $_SERVER['SERVER_ADDR'] ?? '';
    return (
        strpos($host, 'localhost') !== false ||
        strpos($host, '127.0.0.1') !== false ||
        strpos($serverAddr, '192.168.') === 0
    );
}

$env = _homepage_loadEnv();
$dbConfig = _homepage_isLocalEnvironment() ? $env['db_local'] : $env['db_prod'];

return [
    'host' => $dbConfig['host'],
    'port' => $dbConfig['port'] ?? 3306,
    'database' => $dbConfig['database'],
    'username' => $dbConfig['username'],
    'password' => $dbConfig['password'],
    'charset' => $dbConfig['charset'] ?? 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
