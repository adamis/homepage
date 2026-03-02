<?php
/**
 * Instala as tabelas do banco de dados
 * Acesse via: /homepage/database/install.php
 * REMOVER ou proteger em produção!
 */

require_once __DIR__ . '/../config/db_connect.php';

$sql = file_get_contents(__DIR__ . '/schema.sql');

try {
    $pdo->exec($sql);
    echo "<h2>✓ Banco instalado com sucesso!</h2>";
    echo "<p>As tabelas projetos, sistemas, contatos e currículo foram criadas.</p>";
    echo "<p><strong>Importante:</strong> Remova ou proteja este arquivo em produção.</p>";
} catch (PDOException $e) {
    echo "<h2>Erro na instalação</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
