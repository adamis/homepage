<?php
require_once __DIR__ . '/../config/app.php';
$pageTitle = $pageTitle ?? 'Adamis - Desenvolvedor & Portfólio';
$currentPage = $currentPage ?? 'home';

// Headers para evitar cache
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Cache bust: versão baseada na data de modificação do CSS
$cssPath = __DIR__ . '/../assets/css/style.css';
$cssVersion = file_exists($cssPath) ? filemtime($cssPath) : time();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Portfólio e portal de sistemas - Adamis - adamis.com.br">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/assets/css/style.css?v=<?= $cssVersion ?>">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <a href="<?= BASE_URL ?>" class="logo">Adamis<span>.com.br</span></a>
            <nav class="main-nav">
                <a href="<?= BASE_URL ?>" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Início</a>
                <a href="<?= BASE_URL ?>curriculo.php" class="<?= $currentPage === 'curriculo' ? 'active' : '' ?>">Currículo</a>
                <a href="<?= BASE_URL ?>sistemas.php" class="<?= $currentPage === 'sistemas' ? 'active' : '' ?>">Sistemas</a>
                <a href="<?= BASE_URL ?>contato.php" class="<?= $currentPage === 'contato' ? 'active' : '' ?>">Contato</a>
                <a href="<?= BASE_URL ?>login.php" class="header-login" title="Login" aria-label="Login">
                    <i class="fas fa-sign-in-alt"></i>
                </a>
            </nav>
            <button class="menu-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>
    <main class="main-content">
