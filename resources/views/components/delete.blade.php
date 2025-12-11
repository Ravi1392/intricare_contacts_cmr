<div id="deleteContactsModal" class="modal fade">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="deleteContactForm">

                <input type="hidden" id="delete_contact_id" name="id">
                <input type="hidden" id="delete_bulk_ids" value="">

                <div class="modal-header">
                    <h4 class="modal-title" id="deleteModalTitle">Delete Contact</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>

                <div class="modal-body">
                    <p id="deleteModalMessage">Are you sure you want to delete this Record?</p>
                    <p class="text-warning"><small>This action cannot be undone.</small></p>
                </div>

                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
                
            </form>
        </div>
    </div>
</div>