<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Login - Adamis';
$currentPage = 'login';
$recaptchaConfig = require __DIR__ . '/config/recaptcha.php';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/recaptcha_verify.php';
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    
    $erros = [];
    if (empty($email)) $erros[] = 'E-mail é obrigatório';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido';
    if (empty($senha)) $erros[] = 'Senha é obrigatória';
    if (!verificarRecaptcha($recaptchaConfig['secret_key'], $recaptchaResponse)) {
        $erros[] = 'Por favor, valide que você não é um robô (reCAPTCHA).';
    }
    
    if (empty($erros)) {
        $mensagem = '<div class="alert alert-success">Login em desenvolvimento.</div>';
    } else {
        $mensagem = '<div class="alert alert-error">' . implode('<br>', $erros) . '</div>';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Login</h1>
        <p>Área restrita</p>
    </div>
</section>

<section class="login-section">
    <div class="container container-narrow">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <div class="login-card">
            <?= $mensagem ?>
            <form class="form-login" method="POST" action="">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($recaptchaConfig['site_key']) ?>" data-theme="dark"></div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
