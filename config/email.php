<?php
/**
 * Configuração da API de envio de email (auth-service + email-sender-php)
 * Credenciais carregadas de config/env.php (não versionado)
 */

$envPath = __DIR__ . '/env.php';
if (!file_exists($envPath)) {
    die("Arquivo config/env.php não encontrado. Copie config/env.example.php para config/env.php");
}
$env = require $envPath;
$emailConfig = $env['email'] ?? [];

$isLocal = (
    (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ||
    (isset($_SERVER['SERVER_ADDR']) && strpos($_SERVER['SERVER_ADDR'], '192.168.') === 0)
);

return [
    'api_url' => $emailConfig['api_url'] ?? 'https://adamis.com.br/email-sender-php',
    'auth_api_url' => $isLocal
        ? ($emailConfig['auth_api_url_local'] ?? 'http://localhost/auth-service')
        : ($emailConfig['auth_api_url'] ?? 'https://adamis.com.br/auth-service'),
    'username' => $emailConfig['username'] ?? '',
    'password' => $emailConfig['password'] ?? '',
    'destinatario' => $emailConfig['destinatario'] ?? '',
];
