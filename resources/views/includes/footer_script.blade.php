<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

<script>
    // Common js code start
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function showBootstrapAlert(message, type) {
        const alertContainer = $('#ajax-response-message');
        alertContainer.empty(); 
        
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>`;
        
        alertContainer.html(alertHtml);
        
        setTimeout(() => {
            alertContainer.empty();
        }, 5000); 
    }

    function clearValidationErrors(formId) {
        $(formId).find('.is-invalid').removeClass('is-invalid');
        $(formId).find('.text-danger-vmsg').remove();
    }

    function updateSelectionButtons() {
        const selectedCount = $('input[name="options[]"]:checked').length;
        const $deleteBtn = $('#deleteMultipleBtn');
        const $mergeBtn = $('a[href="#mergeContactsModal"]');

        // Disabled/Enabled
        if (selectedCount === 0) {
            $deleteBtn.addClass('disabled').attr('disabled', true);
            $mergeBtn.addClass('disabled').attr('disabled', true);
        } else if (selectedCount === 2) {
            $deleteBtn.removeClass('disabled').attr('disabled', false);
            $mergeBtn.removeClass('disabled').attr('disabled', false);
        } else {
            $deleteBtn.removeClass('disabled').attr('disabled', false);
            $mergeBtn.addClass('disabled').attr('disabled', true);
        }
    }

    // 2. Checkbox Event handller Logic
    $(document).on('change', '#selectAll', function() {
        const isChecked = this.checked;
        $('input[name="options[]"]').prop('checked', isChecked);
        updateSelectionButtons();
    });

    $(document).on('change', 'input[name="options[]"]', function() {
        
        updateSelectionButtons();

        if (!this.checked) {
            $('#selectAll').prop('checked', false);
        }

        if ($('input[name="options[]"]').length === $('input[name="options[]"]:checked').length && $('input[name="options[]"]').length > 0) {
            $('#selectAll').prop('checked', true);
        }
    });

    // Common JS code END

    let currentPage = 1;
    let hasMorePages = true;
    let isLoading = false;

    function loadContacts(page = 1, append = false) {

        if (!hasMorePages && append) {
            return;
        }
        if (isLoading) {
            return;
        }

        isLoading = true;

        let name = $('#search_name').val();
        let email = $('#search_email').val();
        let gender = $('#search_gender').val();

        $.ajax({
            url: '{{ route("contacts.index") }}',
            type: 'GET',
            data: { page: page, name: name, email: email, gender: gender },
            success: function(response) {
                hasMorePages = response.has_more;
                currentPage = response.next_page;
                
                if (append) {
                    //If scrolling is on, add new data.
                    $('#contactTableBody').append(response.html);
                } else {
                    //When loading a new filter or for the first time, replace the table.
                    $('#contactTableBody').html(response.html);
                }
                
                $('[data-toggle="tooltip"]').tooltip(); 
                isLoading = false; // Loading finished.

                if (!hasMorePages) {
                    // Show message if all data is loaded
                    $('#scroll-loading-indicator').text('— End of Contacts —').show();
                } else {
                    $('#scroll-loading-indicator').text('Loading...').hide();
                }

            },
            error: function(xhr) {
                console.log('Error loading contacts:', xhr);
                isLoading = false;
                $('#scroll-loading-indicator').text('Error loading data.').show();
            }
            
        });
    }

    $(document).ready(function() {
        // 1. Initial Load
        loadContacts(1, false);

        // 2. Filter/Search Logic
        $('#search_name, #search_email, #search_gender').on('change keyup', function() {
            currentPage = 1;
            hasMorePages = true;
            loadContacts(1, false);
        });
        
        $(window).scroll(function() {
            // If the user has reached the bottom of the page (80% scroll)
            if ($(window).scrollTop() + $(window).height() >= $(document).height() * 0.8 && hasMorePages && !isLoading) {

                // Show loading indicator
                $('#scroll-loading-indicator').show();

                // Append the next page.
                loadContacts(currentPage, true); 
            }
        });

        function updateCustomFieldValueInput($row) {

            const selectedType = $row.find('.field-type-selector').val();
            const $container = $row.find('.field-value-container');
            
            let newInputHtml = '';
            
            if (selectedType === 'date') {
                newInputHtml = `<input type="date" name="custom_field_value[]" class="form-control">`;
            } else {
                newInputHtml = `<input type="text" name="custom_field_value[]" class="form-control" placeholder="Enter Value">`;
            }

            $container.html(newInputHtml); 
        }

        // Delegated Event: When the dropdown changes
        $(document).on('change', '.field-type-selector', function() {
            updateCustomFieldValueInput($(this).closest('.custom-field-row'));
        });

        function updateCustomFieldButtons($container) {
            const $rows = $container.find('.custom-field-row');
            const totalRows = $rows.length;

            if (totalRows === 0) {
                return; 
            }

            $rows.each(function(index) {
                const $row = $(this);
                const $addBtn = $row.find('.add-custom-field-row');
                const $removeBtn = $row.find('.remove-custom-field-row');

                // 1. ADD button logic
                if (index === totalRows - 1) {
                    // This is the last row: The '+' button should appear.
                    $addBtn.show();
                } else {
                    // This is not the last row: The '+' button should be hidden.
                    $addBtn.hide();
                }

                // 2. REMOVE button logic
                if (totalRows === 1) {
                    // If there is only one row, the 'x' button should be hidden.
                    $removeBtn.hide();
                } else {
                    // If there is more than one row, an 'x' button should appear.
                    $removeBtn.show();
                }
            });
        }

        $(document).on('click', '.add-custom-field-row', function() {

            const $container = $(this).closest('.modal-body').find('#edit-custom-fields-container').length 
                ? $(this).closest('.modal-body').find('#edit-custom-fields-container')
                : $(this).closest('.modal-body').find('#custom-fields-container');

            //Create a new row
            const $newRow = createEmptyCustomFieldRow(); 
            
            //Add to new row container
            $container.append($newRow);
            
            //Update buttons
            updateCustomFieldButtons($container);
        });


        // Remove Row function
        $(document).on('click', '.remove-custom-field-row', function() {
            
            const $container = $(this).closest('.modal-body').find('.col-md-12').has('.custom-field-row').first();
            const $rowToRemove = $(this).closest('.custom-field-row');
            
            // Remove the row
            $rowToRemove.remove();

            updateCustomFieldButtons($container);
            
            if ($container.find('.custom-field-row').length === 0) {
                $container.append(createEmptyCustomFieldRow());
                updateCustomFieldButtons($container);
            }
        });

        // 4. CREATE (Add New Contact) using AJAX
        $('#addContactForm').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            clearValidationErrors('#addContactForm');

            $.ajax({
                url:  "{{URL::to('save')}}",
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#addContactModal').modal('hide');
                    showBootstrapAlert(response.message, 'success');
                    loadContacts(1);
                    $('#addContactForm')[0].reset();
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
        
                    if (xhr.status === 422 && errors) {

                        $.each(errors, function(field, messages) {

                            let input = $('#addContactForm').find(`[name="${field}"]`);

                            if (input.length > 0) {

                                let inputType = input.attr('type');
                                input.addClass('is-invalid');

                                if (inputType === 'radio') {
                                    input.first().closest('.form-group').append(`<small class="text-danger text-danger-vmsg">${messages[0]}</small>`);

                                } else {
                                    input.after(`<small class="text-danger text-danger-vmsg">${messages[0]}</small>`);
                                }
                            }
                        });

                    } else {
                        showBootstrapAlert('An unexpected server error occurred.', 'danger');
                    }
                    
                }
            });
        });

        $('#addContactForm').on('hidden.bs.modal', function () {
            $(this).find('form')[0].reset();
            $(this).find('#customFieldsContainer').empty(); 
        });

        function createEmptyCustomFieldRow() {

            const $templateRow = $('#addContactModal .custom-field-row').first(); 
            
            // Clone the template row
            const $newRow = $templateRow.clone(); 
            
            //Remove the Hidden ID field.
            $newRow.find('input[name="custom_value_id[]"]').remove();
            
            //Clear Field Name and Value
            $newRow.find('input[name="custom_field_name[]"]').val('');
            $newRow.find('input[name="custom_field_value[]"]').val('');
            $newRow.find('.field-type-selector').val('text'); 
            
            $newRow.find('.field-value-container').html(
                '<input type="text" name="custom_field_value[]" class="form-control" placeholder="Enter Value">'
            );
            
            $newRow.find('input, select').prop('readonly', false).prop('disabled', false);
            $newRow.find('.add-custom-field-row').show();
            $newRow.find('.remove-custom-field-row').hide();
            $newRow.show();
            
            return $newRow;
        }

        function createEditCustomFieldRow(item) {

            const fieldName = item.field.field_name || 'N/A';
            const fieldType = item.field.field_type || 'text';
            const fieldValue = item.value || '';
            const customValueId = item.id;

            //Create Field Value Input (ID with name attribute) 
            let valueInputHtml = '';
            const inputName = `custom_field_value[]`;
            
            if (fieldType === 'date') {
                valueInputHtml = `<input type="date" name="${inputName}" class="form-control" value="${fieldValue}">`;
            } else {
                valueInputHtml = `<input type="text" name="${inputName}" class="form-control" value="${fieldValue}" placeholder="Enter Value">`;
            }

            // Create a full row of HTML
            const $row = $(`
                <div class="row custom-field-row mb-2 align-items-center">
                    
                    <input type="hidden" name="custom_value_id[]" value="${customValueId}">
                    
                    <div class="col-4">
                        <input type="text" name="custom_field_name[]" class="form-control" value="${fieldName}"> 
                    </div>
                    <div class="col-3">
                        <select name="custom_field_type[]" class="form-control field-type-selector">
                            <option value="text" ${fieldType === 'text' ? 'selected' : ''}>Text</option>
                            <option value="date" ${fieldType === 'date' ? 'selected' : ''}>Date</option>
                        </select>
                    </div>
                    <div class="col-3 field-value-container">
                        ${valueInputHtml}
                    </div>
                    <div class="col-2 text-right action-buttons">
                        <button type="button" class="btn btn-sm btn-success add-custom-field-row" title="Add Field">+</button>
                        <button type="button" class="btn btn-sm btn-danger remove-custom-field-row" title="Remove Field">&times;</button>
                    </div>
                </div>
            `);
            
            return $row;
        }

        //Fetch Data for Edit Modal
        $(document).on('click', '.edit', function() {
            let id = $(this).data('id'); 
            let $modal = $('#editContactModal');

            const $customContainer = $('#edit-custom-fields-container');
            const $emailContainer = $('#edit-email-container'); 
            const $phoneContainer = $('#edit-phone-container');

            $('#editContactForm')[0].reset();
            clearValidationErrors('#editContactForm');

            $customContainer.empty();
            $emailContainer.empty();
            $phoneContainer.empty();

            url = "{{URL::to('edit')}}";
            url = url + "/" + id;
            
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $('#edit_contact_id').val(response.contact.id);
                    $('#edit_name').val(response.contact.name);

                    let gender = response.contact.gender;

                    if (gender) {
                        $('#editContactModal').find(`input[name="gender"][value="${gender}"]`).prop('checked', true);
                    } else {
                        $('#editContactModal').find('input[name="gender"]').prop('checked', false);
                    }

                    if (response.contact.email && response.contact.email.length > 0) {
                        response.contact.email.forEach(function(item) {
                            $emailContainer.append(createEmailRow(item));
                        });
                    } else {
                        $emailContainer.append(createEmailRow());
                    }

                    if (response.contact.phone && response.contact.phone.length > 0) {
                        response.contact.phone.forEach(function(item) {
                            $phoneContainer.append(createPhoneRow(item));
                        });
                    } else {
                        $phoneContainer.append(createPhoneRow());
                    }
                    
                    $customContainer.empty();

                    if (response.contact.custom_field_values && response.contact.custom_field_values.length > 0) {
                        response.contact.custom_field_values.forEach(function(item) {
                            const $newRow = createEditCustomFieldRow(item); 
                            $customContainer.append($newRow);
                        });
                    } else {
                        const $emptyRow = createEmptyCustomFieldRow(); 
                        $customContainer.append($emptyRow);
                    }
                    
                    updateCustomFieldButtons($customContainer);

                    $modal.modal('show');
                },
                error: function(xhr) {
                    console.error(xhr);
                    alert('Could not fetch contact data.');
                }
            });
        });

        let emailRowCounter = 0;

        function createEmailRow(emailData = {id: '', email: '', is_primary: false}) {
            
            const index = emailData.id || `new_${emailRowCounter++}`; 
            
            const $template = $('#email-row-template').clone().removeAttr('id').show();

            $template.find('input, select').prop('disabled', false);

            $template.find('.email-input').attr('name', `emails[${index}][email]`).val(emailData.email);
            $template.find('.email-id-input').attr('name', `emails[${index}][id]`).val(emailData.id);
            
            $template.find('.is-primary-email')
                .val(index)
                .prop('checked', emailData.is_primary);

            return $template;
        }

        let phoneRowCounter = 0;
        function createPhoneRow(phoneData = {id: '', phone_number: '', is_primary: false}) {
            
            const index = phoneData.id || `new_${phoneRowCounter++}`; 

            const $template = $('#phone-row-template').clone().removeAttr('id').show();

            $template.find('input, select').prop('disabled', false);

            $template.find('.phone-input').attr('name', `phones[${index}][phone_number]`).val(phoneData.phone_number);
            $template.find('.phone-id-input').attr('name', `phones[${index}][id]`).val(phoneData.id);

            $template.find('.is-primary-phone')
                .val(index)
                .prop('checked', phoneData.is_primary);

            return $template;
        }

        $(document).on('click', '.add-email-row', function() {
            $('#edit-email-container').append(createEmailRow());
        });

        $(document).on('click', '.remove-email-row', function() {
            $(this).closest('.row').remove();
        });

        $(document).on('click', '.add-phone-row', function() {
            $('#edit-phone-container').append(createPhoneRow());
        });

        $(document).on('click', '.remove-phone-row', function() {
            $(this).closest('.row').remove();
        });



        //UPDATE (Edit Contact) using AJAX
        $('#editContactForm').on('submit', function(e) {
            e.preventDefault();
            let id = $('#edit_contact_id').val();
            let formData = new FormData(this);
            
            clearValidationErrors('#editContactForm');

            url = "{{URL::to('update')}}";
            url = url + "/" + id;

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#editContactModal').modal('hide');
                    showBootstrapAlert('Contact updated successfully!', 'warning');
                    loadContacts();
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    
                    if (xhr.status === 422 && errors) {
                        $.each(errors, function(field, messages) {
                            let input = $('#editContactForm').find(`[name="${field}"]`);
                            if (input.length > 0) {
                                input.addClass('is-invalid').after(`<small class="text-danger text-danger-vmsg">${messages[0]}</small>`);
                            }
                        });
                    } else {
                        showBootstrapAlert('An unexpected server error occurred during update.', 'danger');
                    }
                }
            });
        });

        //DELETE (Set ID for Delete Modal)
        $(document).on('click', '.delete', function() {

            let id = $(this).data('id');

            $('#deleteModalTitle').text('Delete Contact');
            $('#deleteModalMessage').html('Are you sure you want to delete this contact?');

            $('#delete_contact_id').val(id);
            $('#delete_bulk_ids').val('');

            $('#deleteContactsModal').modal('show');
        });

        $('#deleteMultipleBtn').on('click', function() {
            const selectedIds = [];
            $('input[name="options[]"]:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                showBootstrapAlert('Please select at least one contact to delete.', 'warning');
                return;
            }
            $('#deleteModalTitle').text('Delete Selected Contacts');
            $('#deleteModalMessage').html(`Are you sure you want to delete these ${selectedIds.length} selected contacts?`);

            $('#delete_bulk_ids').val(JSON.stringify(selectedIds));
            $('#delete_contact_id').val(''); 

            $('#deleteContactsModal').modal('show');
        });

        //DELETE (Final Deletion) using AJAX
        $('#deleteContactForm').on('submit', function(e) {
            e.preventDefault();

            let singleId = $('#delete_contact_id').val();
            let bulkIdsJson = $('#delete_bulk_ids').val();

            let dataPayload = {};
            let isBulk = false;
            let url = '';
            
            if (bulkIdsJson) {
                isBulk = true;
                
                let idsArray = JSON.parse(bulkIdsJson);
                
                url = '{{ route("contacts.bulk.destroy") }}';
                dataPayload.ids = idsArray;
                
            } else if (singleId) {
                url = "{{URL::to('delete')}}";
                url = url + "/" + singleId;
                
            } else {
                showBootstrapAlert('No contact selected for deletion.', 'warning');
                $('#deleteContactsModal').modal('hide');
                return;
            }

            $.ajax({
                url: url,
                type: 'DELETE',
                data: dataPayload,
                success: function(response) {
                    $('#deleteContactsModal').modal('hide');
                    showBootstrapAlert(response.message, 'success');
                    loadContacts();

                    if (isBulk) {
                        $('input[name="options[]"]').prop('checked', false);
                        $('#selectAll').prop('checked', false); 
                        updateDeleteButton();
                    }
                },
                error: function() {
                    let errorMsg = 'Error deleting contact.';
                    if (isBulk) {
                        errorMsg = 'Error deleting selected contacts.';
                    }
                    showBootstrapAlert(errorMsg, 'danger');
                }
            });
            
        });

        // Merge Button Click Handler:
        $(document).on('click', '#mergeMultipleBtn', function(e) {

            if ($(this).hasClass('disabled')) {
                e.preventDefault(); 
                return;
            }

            const selectedIds = $('input[name="options[]"]:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length !== 2) {
                showBootstrapAlert('Please select exactly two contacts to merge.', 'warning');
                e.preventDefault();
                return;
            }
            
            $('#finalMergeButton').prop('disabled', true).text('Finalize Merge');
            $('#mergeContactsModalBody').html('<p class="text-center text-info">Loading contact data for merge...</p>');
            $('#mergeContactsModal').modal('show');

            $.ajax({
                url: '{{ route("contacts.fetch.merge.data") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: selectedIds
                },
                success: function(response) {
                    populateMergeModal(response.contact1, response.contact2);
                },
                error: function(xhr) {
                    $('#mergeContactsModalBody').html('<p class="text-danger text-center">Error loading contact data for merge. (Server error or route missing)</p>');
                    console.error('Merge Data Error:', xhr);
                }
            });
        });

        //Merge Modal
        function populateMergeModal(c1, c2) {
            const $container = $('#mergeContactsModalBody');
            $container.empty();

            // helper: emails array -> HTML string
            function renderEmails(emailsArr) {
                if (!emailsArr || !emailsArr.length) return '— N/A —';
                return emailsArr.map(e => {
                    const email = String(e.email || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    return `${email}`;
                }).join(', ');
            }

            // helper: phones array -> HTML string
            function renderPhones(phonesArr) {
                if (!phonesArr || !phonesArr.length) return '— N/A —';
                return phonesArr.map(p => {
                    const phone = String(p.phone_number || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    return `${phone}`;
                }).join(', ');
            }

            // Prepare aggregated fields from the real arrays
            const aggr1 = {
                id: c1.id,
                name: c1.name || '— N/A —',
                gender: c1.gender || '— N/A —',
                all_emails: renderEmails(c1.emails),
                all_phones: renderPhones(c1.phones)
            };
            const aggr2 = {
                id: c2.id,
                name: c2.name || '— N/A —',
                gender: c2.gender || '— N/A —',
                all_emails: renderEmails(c2.emails),
                all_phones: renderPhones(c2.phones)
            }; 
            
            let html = `
                <div class="alert alert-info text-center">
                    **Instruction:** Select the **Master Contact** below. The Duplicate Contact will be merged into the Master and then **marked as merged**.
                    <br>For **Custom Fields**, you can select which source's value to keep.
                </div>

                <div class="row text-center font-weight-bold mb-3 border-bottom pb-2">
                    <div class="col-5">Contact 1 (ID: ${aggr1.id})</div>
                    <div class="col-2">Field</div>
                    <div class="col-5">Contact 2 (ID: ${aggr2.id})</div>
                </div>
                
                <h5 class="text-primary mt-4 mb-3">Standard Fields (Master Value Retained)</h5>
            `;

            const rows = [
                { title: 'Name', v1: aggr1.name, v2: aggr2.name },
                { title: 'Emails', v1: aggr1.all_emails, v2: aggr2.all_emails },
                { title: 'Phone Numbers', v1: aggr1.all_phones, v2: aggr2.all_phones },
                { title: 'Gender', v1: aggr1.gender, v2: aggr2.gender },
            ];
            
            // 1. Standard Fields
            rows.forEach(field => {
                const isSame = field.v1 === field.v2 && field.v1 !== '— N/A —';

                html += `
                    <div class="row merge-field-row align-items-center mb-2 pb-2 border-bottom">
                        <div class="col-5">
                            <div class="w-100 p-2 border rounded ${isSame ? 'bg-light' : 'bg-white'}">
                                <span class="font-weight-bold">${field.title}:</span> ${field.v1}
                            </div>
                        </div>
                        <div class="col-2 text-center">
                            <span class="badge badge-info">${field.title}</span>
                            ${isSame ? '<span class="badge badge-secondary mt-1">Same</span>' : ''}
                        </div>
                        <div class="col-5">
                            <div class="w-100 p-2 border rounded ${isSame ? 'bg-light' : 'bg-white'}">
                                <span class="font-weight-bold">${field.title}:</span> ${field.v2}
                            </div>
                        </div>
                    </div>
                `;
            });

            //Control to select Master Contact (FINAL STEP)
            html += `
                <hr>
                <div class="form-group text-center mt-4">
                    <label class="d-block font-weight-bold mb-2 text-danger">FINAL STEP: Select the Contact to keep (Master)</label>
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-outline-success master-btn" data-master-id="${aggr1.id}" data-duplicate-id="${aggr2.id}">
                            <input type="radio" name="final_master_radio" value="${aggr1.id}" required> Contact 1 (ID: ${aggr1.id}) - ${aggr1.name}
                        </label>
                        <label class="btn btn-outline-warning master-btn" data-master-id="${aggr2.id}" data-duplicate-id="${aggr1.id}">
                            <input type="radio" name="final_master_radio" value="${aggr2.id}"> Contact 2 (ID: ${aggr2.id}) - ${aggr2.name}
                        </label>
                    </div>
                </div>
                <div class="alert alert-success mt-3" id="mergeSummary">
                    Please select the final Master Contact to enable the Merge button.
                </div>
            `;

            $container.html(html);

            //Set Hidden IDs after selecting Master Contact
            $('.master-btn').on('click', function() {
                const masterId = $(this).data('master-id');
                const duplicateId = $(this).data('duplicate-id');
                
                $('#final_master_id').val(masterId);
                $('#final_duplicate_id').val(duplicateId);
                
                // Final Merge Confirmation Message
                $('#mergeSummary').html(`**Master Selected:** ID **${masterId}** will be retained. **Duplicate:** ID **${duplicateId}** will be merged and **marked as merged**.`);
                $('#finalMergeButton').prop('disabled', false); 
            });
        }

        // Final Merge Submission Logic
        $('#mergeContactForm').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            
            // Serialized form data
            const formData = $form.serializeArray();

            // Checking Master ID
            const masterId = $('#final_master_id').val();
            if (!masterId) {
                showBootstrapAlert('Master Contact निवडणे आवश्यक आहे.', 'danger');
                return;
            }
            
            //Merge button disabled and Text changed
            $('#finalMergeButton').prop('disabled', true).text('Merging...');

            $.ajax({
                url: '{{ route("contacts.merge") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#mergeContactsModal').modal('hide');
                    showBootstrapAlert(response.message || 'Contacts merged successfully!', 'success');
                    loadContacts();
                    $('input[name="options[]"]').prop('checked', false);
                    updateSelectionButtons();
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON.message || 'Error occurred during merging.';
                    showBootstrapAlert('Merge Error: ' + errorMsg, 'danger');
                },
                complete: function() {
                    $('#finalMergeButton').prop('disabled', false).text('Finalize Merge');
                }
            });
        });

    });
</script>