<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Adamis - Desenvolvedor, Portfólio e Portal de Sistemas';
$currentPage = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Olá, sou <span class="highlight">Adamis</span></h1>
            <p class="hero-subtitle">Desenvolvedor full-stack</p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>curriculo.php" class="btn btn-primary">Ver Currículo</a>
                <a href="<?= BASE_URL ?>sistemas.php" class="btn btn-secondary">Acessar Sistemas</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="code-window">
                <div class="code-header">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                    <span class="code-title">adamis.com.br</span>
                </div>
                <pre class="code-content"><code><span class="keyword">const</span> dev = {
  nome: <span class="string">'Adamis'</span>,
  skills: [<span class="string">'Java'</span>, <span class="string">'Spring Boot'</span>, <span class="string">'Angular'</span>, <span class="string">'Oracle'</span>],
  site: <span class="string">'adamis.com.br'</span>
};</code></pre>
            </div>
        </div>
    </div>
</section>

<section class="quick-links">
    <div class="container">
        <h2>Acesso Rápido</h2>
        <div class="links-grid">
            <a href="<?= BASE_URL ?>sistemas.php" class="link-card">
                <i class="fas fa-boxes-stacked"></i>
                <h3>Sistemas</h3>
                <p>Portal para meus sistemas hospedados</p>
            </a>
            <a href="<?= BASE_URL ?>curriculo.php" class="link-card">
                <i class="fas fa-file-alt"></i>
                <h3>Currículo</h3>
                <p>Formação, experiência e competências</p>
            </a>
            <a href="<?= BASE_URL ?>contato.php" class="link-card">
                <i class="fas fa-envelope"></i>
                <h3>Contato</h3>
                <p>Entre em contato comigo</p>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
