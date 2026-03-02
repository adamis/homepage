<?php
/**
 * Configuração reCAPTCHA v2
 * Chaves carregadas de config/env.php (não versionado)
 */

$envPath = __DIR__ . '/env.php';
if (!file_exists($envPath)) {
    die("Arquivo config/env.php não encontrado. Copie config/env.example.php para config/env.php");
}
$env = require $envPath;
$recaptcha = $env['recaptcha'] ?? [];

return [
    'site_key' => $recaptcha['site_key'] ?? '',
    'secret_key' => $recaptcha['secret_key'] ?? '',
];
