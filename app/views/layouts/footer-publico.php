    </main>

    <?php if (!isset($_SESSION['user_id'])): ?>
    <!-- PIE DE PÁGINA -->
    <footer class="pie-publico">
        <span>CampusMind · SC-502 Ambiente Web · Grupo 1</span>
        <span class="pie-enlaces">
            <a href="<?= BASE_URL ?>/pagina/privacidad">Privacidad y términos</a>
            <a href="<?= BASE_URL ?>/pagina/ayuda">Ayuda en crisis</a>
            <a href="<?= BASE_URL ?>/auth/index">Iniciar sesión</a>
        </span>
    </footer>
    <?php endif; ?>

    <!-- Avisos (toasts de Bootstrap): los crea mostrarAlerta() de global.js -->
    <div class="toast-container position-fixed top-0 end-0 p-3 mt-5" id="contenedorAvisos"></div>

    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/js/global.js"></script>
    <script src="<?= dirname(BASE_URL) ?>/assets/js/publico.js"></script>
    <?php if (isset($data['js'])): ?>
    <?php // ?v= cambia cada vez que se guarda el archivo, para que el navegador no use una copia vieja ?>
    <script src="<?= dirname(BASE_URL) ?>/<?= str_replace(' ', '%20', $data['js']) ?>?v=<?= @filemtime('../' . $data['js']) ?>"></script>
    <?php endif; ?>
</body>
</html>
