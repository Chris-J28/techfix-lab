</main>

<!-- Modal reutilizable de confirmacion para eliminar (protegido con CSRF) -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title d-flex align-items-center gap-2" id="confirmDeleteLabel">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= e(t('modal_delete_title')) ?></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="confirmDeleteMessage" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i><?= e(t('btn_cancel')) ?>
                </button>
                <form id="confirmDeleteForm" method="POST" action="">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="equipo_id" id="deleteEquipoId" value="">
                    <input type="hidden" name="num_servicio" id="deleteNumServicio" value="">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill me-1"></i><?= e(t('modal_confirm_btn')) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="border-top py-3 mt-auto techfix-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-body-secondary">
        <span><i class="bi bi-wrench-adjustable-circle me-1"></i><?= e(t('footer_copy')) ?></span>
        <span>© <?= date('Y') ?> <?= e(t('app_name')) ?></span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>