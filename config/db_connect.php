<?php
/**
 * Conexão PDO com o banco de dados
 */

$dbConfig = require __DIR__ . '/database.php';

$dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset={$dbConfig['charset']}";

try {
    $pdo = new PDO(
        $dsn,
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['options']
    );
} catch (PDOException $e) {
    error_log("Erro de conexão: " . $e->getMessage());
    if (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false) {
        die("Erro ao conectar ao banco: " . $e->getMessage());
    }
    die("Erro ao conectar. Tente novamente mais tarde.");
}
