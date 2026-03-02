<?php
/**
 * Envia email via API email-sender-php
 * @return array ['success' => bool, 'message' => string]
 */
function enviarEmailContato(array $config, string $nome, string $email, string $assunto, string $mensagem): array {
    $baseUrl = rtrim($config['api_url'], '/');
    
    // 1. Gerar token (via auth-service)
    $authUrl = rtrim($config['auth_api_url'] ?? $config['api_url'], '/');
    $tokenData = _gerarToken($authUrl, $config['username'], $config['password']);
    if (!$tokenData || empty($tokenData['token'])) {
        return [
            'success' => false,
            'message' => 'Erro ao obter token da API de email: ' . ($tokenData['message'] ?? 'Resposta inválida')
        ];
    }

    // 2. Montar email para adamisstarling@gmail.com
    $titulo = $assunto ? "Contato Site - {$assunto}" : 'Contato do Site adamis.com.br';
    $corpo = "Nome: {$nome}\n";
    $corpo .= "Email: {$email}\n";
    $corpo .= "Assunto: " . ($assunto ?: '-') . "\n\n";
    $corpo .= "Mensagem:\n{$mensagem}";

    // 3. Enviar email
    $payload = [
        'email' => $config['destinatario'],
        'titulo' => $titulo,
        'corpo' => $corpo,
        'fromName' => $nome . ' (Contato Site)',
        'isHtml' => false
    ];

    return _enviarEmail($baseUrl, $tokenData['token'], $payload);
}

function _gerarToken(string $authUrl, string $username, string $password): array {
    $url = rtrim($authUrl, '/') . '/api/generate-token.php';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode([
            'username' => $username,
            'password' => $password,
            'client_id' => 'homepage-contato',
            'scopes' => ['email:send'],
            'single_use' => false
        ])
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return json_decode($response ?: '{}', true) ?? ['success' => false];
}

function _enviarEmail(string $baseUrl, string $token, array $data): array {
    $ch = curl_init($baseUrl . '/send-email.php');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return json_decode($response ?: '{}', true) ?? ['success' => false, 'message' => 'Resposta inválida'];
}
