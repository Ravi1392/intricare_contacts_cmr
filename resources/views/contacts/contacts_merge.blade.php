<div id="mergeContactsModal" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="mergeContactForm">
                @csrf
                <input type="hidden" name="master_id" id="final_master_id">
                <input type="hidden" name="duplicate_id" id="final_duplicate_id">

                <div class="modal-header">
                    <h4 class="modal-title">Merge Selected Contacts</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>

                <div class="modal-body" id="mergeContactsModalBody">
                    <p class="text-center text-muted">Please select exactly two contacts to initiate merge.</p>
                </div>

                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
                    <button type="submit" id="finalMergeButton" class="btn btn-primary" disabled>Finalize Merge</button>
                </div>
            </form>
        </div>
    </div>
</div>