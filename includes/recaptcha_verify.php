<?php
/**
 * Verifica a resposta do reCAPTCHA
 * @param string $secretKey Chave secreta
 * @param string $response Token g-recaptcha-response
 * @param string $remoteIp IP do usuário (opcional)
 * @return bool true se válido
 */
function verificarRecaptcha(string $secretKey, string $response, ?string $remoteIp = null): bool {
    if (empty($response)) {
        return false;
    }
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secretKey,
        'response' => $response,
        'remoteip' => $remoteIp ?? ($_SERVER['REMOTE_ADDR'] ?? null)
    ];
    $opts = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    $ctx = stream_context_create($opts);
    $result = @file_get_contents($url, false, $ctx);
    if ($result === false) {
        return false;
    }
    $json = json_decode($result, true);
    return ($json['success'] ?? false) === true;
}
