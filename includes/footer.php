    </main>
    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Adamis - adamis.com.br. Todos os direitos reservados.</p>
            <div class="footer-links">
                <a href="https://github.com" target="_blank" rel="noopener"><i class="fab fa-github"></i></a>
                <a href="https://linkedin.com" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </footer>
<?php
defined('BASE_URL') || require_once __DIR__ . '/../config/app.php';
$jsPath = __DIR__ . '/../assets/js/main.js';
$jsVersion = file_exists($jsPath) ? filemtime($jsPath) : time();
?>
    <script src="<?= rtrim(BASE_URL, '/') ?>/assets/js/main.js?v=<?= $jsVersion ?>"></script>
</body>
</html>
