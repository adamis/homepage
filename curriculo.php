<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Currículo - Adamis Starling';
$currentPage = 'curriculo';
require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/includes/header.php';

/** Converte texto com quebras de linha em HTML com parágrafos */
function curriculoTextoHtml(string $texto): string {
    $texto = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    $paragrafos = preg_split('/\r?\n\s*\r?\n/', trim($texto), -1, PREG_SPLIT_NO_EMPTY);
    if (count($paragrafos) === 1) {
        return '<p class="curriculo-paragrafo">' . nl2br($paragrafos[0]) . '</p>';
    }
    $html = '';
    foreach ($paragrafos as $p) {
        $html .= '<p class="curriculo-paragrafo">' . nl2br(trim($p)) . '</p>';
    }
    return $html;
}

/** Divide responsabilidades por linha (\n ou \r\n) */
function curriculoLinhas(string $texto): array {
    return array_filter(array_map('trim', preg_split('/\r?\n/', $texto)));
}

$perfil = null;
$experiencias = [];
$formacoes = [];
$certificacoes = [];
$competencias = [];
$idiomas = [];

try {
    $perfil = $pdo->query("SELECT * FROM curriculo_perfil ORDER BY id DESC LIMIT 1")->fetch();
    $experiencias = $pdo->query("SELECT * FROM curriculo_experiencia ORDER BY ordem ASC")->fetchAll();
    $formacoes = $pdo->query("SELECT * FROM curriculo_formacao ORDER BY ordem ASC")->fetchAll();
    $certificacoes = $pdo->query("SELECT * FROM curriculo_certificacao ORDER BY ordem ASC")->fetchAll();
    $competencias = $pdo->query("SELECT * FROM curriculo_competencia ORDER BY ordem ASC")->fetchAll();
    $idiomas = $pdo->query("SELECT * FROM curriculo_idioma ORDER BY ordem ASC")->fetchAll();
} catch (PDOException $e) {
    // Tabelas podem não existir ainda
}
?>

<section class="page-header">
    <div class="container">
        <h1>Currículo</h1>
        <p>Adamis Starling da Rocha – Desenvolvedor Java Sênior Full-Stack</p>
    </div>
</section>

<section class="curriculo-content">
    <div class="container container-curriculo">
        <?php if (!$perfil): ?>
        <div class="empty-state">
            <i class="fas fa-file-alt"></i>
            <p>Currículo não cadastrado ainda.</p>
            <p class="muted">Execute o <a href="<?= rtrim(BASE_URL, '/') ?>/database/install.php" class="link-accent">install.php</a> para criar as tabelas e dados iniciais.</p>
        </div>
        <?php else: ?>

        <article class="curriculo-card curriculo-perfil">
            <h2 class="curriculo-nome"><?= htmlspecialchars($perfil['nome']) ?></h2>
            <div class="curriculo-contatos">
                <?php if (!empty($perfil['telefone1'])): ?>
                <a href="tel:<?= preg_replace('/\D/', '', $perfil['telefone1']) ?>" class="curriculo-contact-item"><i class="fas fa-phone"></i><?= htmlspecialchars($perfil['telefone1']) ?></a>
                <?php endif; ?>
                <?php if (!empty($perfil['telefone2'])): ?>
                <a href="tel:<?= preg_replace('/\D/', '', $perfil['telefone2']) ?>" class="curriculo-contact-item"><i class="fas fa-phone"></i><?= htmlspecialchars($perfil['telefone2']) ?></a>
                <?php endif; ?>
                <?php if (!empty($perfil['email'])): ?>
                <a href="mailto:<?= htmlspecialchars($perfil['email']) ?>" class="curriculo-contact-item"><i class="fas fa-envelope"></i><?= htmlspecialchars($perfil['email']) ?></a>
                <?php endif; ?>
                <?php if (!empty($perfil['linkedin_url'])): ?>
                <a href="<?= htmlspecialchars($perfil['linkedin_url']) ?>" target="_blank" rel="noopener" class="curriculo-contact-item"><i class="fab fa-linkedin"></i>LinkedIn</a>
                <?php endif; ?>
                <?php if (!empty($perfil['site_url'])): ?>
                <a href="<?= htmlspecialchars($perfil['site_url']) ?>" target="_blank" rel="noopener" class="curriculo-contact-item"><i class="fas fa-globe"></i>adamis.com.br</a>
                <?php endif; ?>
                <?php if (!empty($perfil['github_url'])): ?>
                <a href="<?= htmlspecialchars($perfil['github_url']) ?>" target="_blank" rel="noopener" class="curriculo-contact-item"><i class="fab fa-github"></i>GitHub</a>
                <?php endif; ?>
                <?php if (!empty($perfil['cidade']) || !empty($perfil['estado']) || !empty($perfil['disponibilidade'])): ?>
                <span class="curriculo-contact-item curriculo-contact-location"><i class="fas fa-map-marker-alt"></i><?= htmlspecialchars(trim(($perfil['cidade'] ?? '') . ($perfil['estado'] ? ', ' . $perfil['estado'] : ''))) ?><?= !empty($perfil['disponibilidade']) ? ' · ' . htmlspecialchars($perfil['disponibilidade']) : '' ?></span>
                <?php endif; ?>
            </div>
            <?php if (!empty($perfil['objetivo'])): ?>
            <div class="curriculo-secao-interna">
                <h4 class="curriculo-subtitulo">Objetivo</h4>
                <div class="curriculo-texto"><?= curriculoTextoHtml($perfil['objetivo']) ?></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($perfil['resumo'])): ?>
            <div class="curriculo-secao-interna">
                <h4 class="curriculo-subtitulo">Resumo Profissional</h4>
                <div class="curriculo-texto"><?= curriculoTextoHtml($perfil['resumo']) ?></div>
            </div>
            <?php endif; ?>
        </article>

        <?php if (!empty($experiencias)): ?>
        <article class="curriculo-card curriculo-secao-card">
            <h3 class="curriculo-secao-titulo"><i class="fas fa-briefcase"></i> Experiência Profissional</h3>
            <?php foreach ($experiencias as $exp): ?>
            <div class="curriculo-experiencia-item">
                <div class="curriculo-exp-header">
                    <div class="curriculo-exp-empresa"><?= htmlspecialchars($exp['empresa']) ?></div>
                    <span class="curriculo-periodo"><?= htmlspecialchars($exp['periodo_inicio'] ?? '') ?> – <?= htmlspecialchars($exp['periodo_fim'] ?? 'Atual') ?></span>
                </div>
                <div class="curriculo-cargo"><?= htmlspecialchars($exp['cargo'] ?? '') ?></div>
                <?php if (!empty($exp['tecnologias'])): ?>
                <div class="curriculo-tecnologias-wrap">
                    <?php foreach (array_filter(array_map('trim', explode(',', $exp['tecnologias']))) as $tech): ?>
                    <span class="curriculo-tech-tag"><?= htmlspecialchars($tech) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($exp['responsabilidades'])): ?>
                <ul class="curriculo-lista">
                    <?php foreach (curriculoLinhas($exp['responsabilidades']) as $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </article>
        <?php endif; ?>

        <?php if (!empty($formacoes)): ?>
        <article class="curriculo-card curriculo-secao-card">
            <h3 class="curriculo-secao-titulo"><i class="fas fa-graduation-cap"></i> Formação Acadêmica</h3>
            <div class="curriculo-formacao-grid">
                <?php foreach ($formacoes as $f): ?>
                <div class="curriculo-formacao-item">
                    <span class="curriculo-formacao-curso"><?= htmlspecialchars($f['curso']) ?></span>
                    <span class="curriculo-formacao-inst"><?= htmlspecialchars($f['instituicao'] ?? '') ?><?= !empty($f['ano']) ? ' · ' . htmlspecialchars($f['ano']) : '' ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </article>
        <?php endif; ?>

        <?php if (!empty($certificacoes)): ?>
        <article class="curriculo-card curriculo-secao-card">
            <h3 class="curriculo-secao-titulo"><i class="fas fa-award"></i> Certificações e Capacitações</h3>
            <ul class="curriculo-lista curriculo-cert-lista">
                <?php foreach ($certificacoes as $c): ?>
                <li><span class="curriculo-cert-nome"><?= htmlspecialchars($c['nome']) ?></span><?= !empty($c['detalhes']) ? ' <span class="curriculo-cert-detalhes">' . htmlspecialchars($c['detalhes']) . '</span>' : '' ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
        <?php endif; ?>

        <?php if (!empty($competencias)): ?>
        <article class="curriculo-card curriculo-secao-card">
            <h3 class="curriculo-secao-titulo"><i class="fas fa-code"></i> Competências Técnicas</h3>
            <div class="curriculo-competencias-grid">
                <?php foreach ($competencias as $comp): ?>
                <div class="curriculo-competencia-item">
                    <span class="curriculo-competencia-cat"><?= htmlspecialchars($comp['categoria']) ?></span>
                    <div class="curriculo-competencia-tags">
                        <?php foreach (array_filter(array_map('trim', preg_split('/[,;]/', $comp['itens']))) as $item): ?>
                        <span class="curriculo-skill-tag"><?= htmlspecialchars($item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </article>
        <?php endif; ?>

        <?php if (!empty($idiomas)): ?>
        <article class="curriculo-card curriculo-secao-card">
            <h3 class="curriculo-secao-titulo"><i class="fas fa-language"></i> Idiomas</h3>
            <div class="curriculo-idiomas-list">
                <?php foreach ($idiomas as $idioma): ?>
                <div class="curriculo-idioma-item">
                    <span class="curriculo-idioma-nome"><?= htmlspecialchars($idioma['idioma']) ?></span>
                    <span class="curriculo-idioma-nivel"><?= htmlspecialchars($idioma['nivel'] ?? '') ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </article>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
