<?php
/**
 * Template de variáveis de ambiente - NÃO contém dados reais
 * Copie este arquivo para env.php e preencha com suas credenciais
 * O arquivo env.php NÃO deve ser versionado (está no .gitignore)
 */
return [
    // Banco de dados - ambiente LOCAL (XAMPP/desenvolvimento)
    'db_local' => [
        'host' => '192.168.0.184',
        'port' => 3306,
        'database' => 'homepage',
        'username' => 'root',
        'password' => 'SUA_SENHA_LOCAL',
        'charset' => 'utf8mb4',
    ],
    // Banco de dados - ambiente PRODUÇÃO (Hostinger)
    'db_prod' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'SEU_DATABASE',
        'username' => 'SEU_USUARIO',
        'password' => 'SUA_SENHA_HOSTINGER',
        'charset' => 'utf8mb4',
    ],
    // API de email (auth-service + email-sender-php)
    'email' => [
        'api_url' => 'https://adamis.com.br/email-sender-php',
        'auth_api_url' => 'https://adamis.com.br/auth-service',
        'auth_api_url_local' => 'http://localhost/auth-service',
        'username' => 'USUARIO_AUTH_SERVICE',
        'password' => 'SENHA_DO_USUARIO',
        'destinatario' => 'seu-email@exemplo.com',
    ],
    // reCAPTCHA v2 - https://www.google.com/recaptcha/admin
    'recaptcha' => [
        'site_key' => 'CHAVE_SITE_PUBLICA',
        'secret_key' => 'CHAVE_SECRETA',
    ],
];
