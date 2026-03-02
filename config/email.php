<?php
/**
 * Configuração da API de envio de email (email-sender-php)
 * Mesmo servidor/domínio - envia contatos para o email abaixo
 */

$isLocal = (
    (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ||
    (isset($_SERVER['SERVER_ADDR']) && strpos($_SERVER['SERVER_ADDR'], '192.168.') === 0)
);

return [
    'api_url' => 'https://adamis.com.br/email-sender-php',
    'auth_api_url' => $isLocal ? 'http://localhost/auth-service' : 'https://adamis.com.br/auth-service',
    'username' => 'homepage',      // Usuário do email-sender-php (tabela users)
    'password' => 'homepage1234@',   // Senha do usuário
    'destinatario' => 'adamisstarling@gmail.com',
];
