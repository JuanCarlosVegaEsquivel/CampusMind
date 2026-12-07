    </main>

    <!-- Avisos (toasts de Bootstrap): los crea mostrarAlerta() de global.js -->
    <div class="toast-container position-fixed top-0 end-0 p-3 mt-5" id="contenedorAvisos"></div>

    <!-- Ventana para confirmar una acción (modal de Bootstrap): la usa confirmar() de global.js -->
    <div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="tituloConfirmar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="tituloConfirmar"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="textoConfirmar"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secundario" data-bs-dismiss="modal" id="btnNoConfirmar">Cancelar</button>
                    <button type="button" class="btn" id="btnConfirmar"></button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
