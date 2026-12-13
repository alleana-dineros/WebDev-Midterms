<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="deleteModalTitle">Delete item?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-muted" id="deleteModalMessage">
                Are you sure you want to delete this?
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>

                <form id="deleteModalForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteModalSubmitBtn">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteModal = document.getElementById('deleteConfirmModal');
    if (!deleteModal) return;

    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        document.getElementById('deleteModalTitle').textContent = button.getAttribute('data-title');
        document.getElementById('deleteModalMessage').textContent = button.getAttribute('data-message');
        document.getElementById('deleteModalForm').setAttribute('action', button.getAttribute('data-action'));
        document.getElementById('deleteModalSubmitBtn').textContent = button.getAttribute('data-confirm-label') || 'Delete';
    });
});
</script>