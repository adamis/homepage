<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Contato - Adamis';
$currentPage = 'contato';
$mensagem = '';
$recaptchaConfig = require __DIR__ . '/config/recaptcha.php';
if (isset($_GET['enviado']) && $_GET['enviado'] === '1') {
    $mensagem = '<div class="alert alert-success">Mensagem enviada com sucesso!</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/config/db_connect.php';
    require_once __DIR__ . '/includes/recaptcha_verify.php';
    
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $texto = trim($_POST['mensagem'] ?? '');
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    
    $erros = [];
    if (empty($nome)) $erros[] = 'Nome é obrigatório';
    if (empty($email)) $erros[] = 'E-mail é obrigatório';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido';
    if (empty($texto)) $erros[] = 'Mensagem é obrigatória';
    if (!verificarRecaptcha($recaptchaConfig['secret_key'], $recaptchaResponse)) {
        $erros[] = 'Por favor, valide que você não é um robô (reCAPTCHA).';
    }
    
    if (empty($erros)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $assunto, $texto]);
            
            // Enviar email via API email-sender-php para adamisstarling@gmail.com
            $emailConfig = require __DIR__ . '/config/email.php';
            require_once __DIR__ . '/includes/email_sender.php';
            $result = enviarEmailContato($emailConfig, $nome, $email, $assunto, $texto);
            
            if ($result['success']) {
                header('Location: ' . BASE_URL . 'contato.php?enviado=1');
                exit;
            } else {
                // Salvo no banco, mas email falhou
                header('Location: ' . BASE_URL . 'contato.php?enviado=1');
                exit;
            }
        } catch (PDOException $e) {
            $mensagem = '<div class="alert alert-error">Erro ao enviar. Verifique se a tabela contatos existe.</div>';
        }
    } else {
        $mensagem = '<div class="alert alert-error">' . implode('<br>', $erros) . '</div>';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Contato</h1>
        <p>Entre em contato comigo</p>
    </div>
</section>

<section class="contato-form-section">
    <div class="container container-narrow">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <?= $mensagem ?>
        <form method="POST" class="form-contato">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" autocomplete="name">
            </div>
            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="assunto">Assunto</label>
                <input type="text" id="assunto" name="assunto" value="<?= htmlspecialchars($_POST['assunto'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="mensagem">Mensagem *</label>
                <textarea id="mensagem" name="mensagem" rows="5" required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($recaptchaConfig['site_key']) ?>" data-theme="dark"></div>
            </div>
            <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
