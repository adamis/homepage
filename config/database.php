<?php
/**
 * Configuração de conexão com o banco de dados MySQL
 * Detecta automaticamente ambiente local ou Hostinger
 */

// Detecta ambiente: local (XAMPP/desenvolvimento) ou produção (Hostinger)
function isLocalEnvironment(): bool {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $serverAddr = $_SERVER['SERVER_ADDR'] ?? '';
    return (
        strpos($host, 'localhost') !== false ||
        strpos($host, '127.0.0.1') !== false ||
        strpos($serverAddr, '192.168.') === 0
    );
}

if (isLocalEnvironment()) {
    // Ambiente LOCAL - MySQL em 192.168.0.184
    return [
        'host' => '192.168.0.184',
        'port' => 3306,
        'database' => 'homepage',
        'username' => 'root',  // Ajuste se usar outro usuário
        'password' => 'A1s2d3f4g5@#$',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    ];
} else {
    // Ambiente HOSTINGER - Produção
    return [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'u110440434_homepage',
        'username' => 'u110440434_homepage',  // Ajuste conforme painel Hostinger
        'password' => 'g*RiAg4Mf',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    ];
}
