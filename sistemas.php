<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Sistemas - Portal Adamis';
$currentPage = 'sistemas';
require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/includes/header.php';

$sistemas = [];
try {
    $stmt = $pdo->query("SELECT * FROM sistemas WHERE ativo = 1 ORDER BY ordem ASC");
    $sistemas = $stmt->fetchAll();
} catch (PDOException $e) {
    $sistemas = [];
}
?>

<section class="page-header">
    <div class="container">
        <h1>Meus Sistemas</h1>
        <p>Portal para os sistemas hospedados na Hostinger</p>
    </div>
</section>

<section class="sistemas-grid">
    <div class="container">
        <?php if (empty($sistemas)): ?>
        <div class="empty-state">
            <i class="fas fa-boxes-stacked"></i>
            <p>Nenhum sistema cadastrado ainda.</p>
            <p class="muted">Execute o <a href="<?= rtrim(BASE_URL, '/') ?>/database/install.php" class="link-accent">install.php</a> para criar as tabelas.</p>
        </div>
        <?php else: ?>
        <div class="systems-cards">
            <?php foreach ($sistemas as $sistema): ?>
            <a href="<?= htmlspecialchars($sistema['url']) ?>" target="_blank" rel="noopener" class="system-card" style="--accent: <?= htmlspecialchars($sistema['cor'] ?? '#6366f1') ?>">
                <div class="system-icon">
                    <i class="fas <?= htmlspecialchars($sistema['icone'] ?? 'fa-link') ?>"></i>
                </div>
                <h3><?= htmlspecialchars($sistema['nome']) ?></h3>
                <p><?= htmlspecialchars($sistema['descricao'] ?? '') ?></p>
                <span class="system-link">Acessar <i class="fas fa-external-link-alt"></i></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
