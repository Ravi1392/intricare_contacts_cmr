<div id="editContactModal" class="modal fade">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <form id="editContactForm" enctype="multipart/form-data">
                @csrf 
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" id="edit_contact_id" name="contact_id"> 
                
                <div class="modal-header">
                    <h4 class="modal-title">Edit Contact</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                
                <div class="modal-body">
                    <div class="row"> 
                        
                        {{-- Name Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" id="edit_name" class="form-control">
                            </div>
                        </div>

                        {{-- Gender Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gender</label>
                                <div class="d-flex flex-wrap"> 
                                    <div class="form-check mr-4 mb-2"> 
                                        <input class="form-check-input" type="radio" name="gender" id="edit_gender_male" value="male">
                                        <label class="form-check-label" for="edit_gender_male">Male</label>
                                    </div>
                                    <div class="form-check mr-4 mb-2">
                                        <input class="form-check-input" type="radio" name="gender" id="edit_gender_female" value="female">
                                        <label class="form-check-label" for="edit_gender_female">Female</label>
                                    </div>
                                    <div class="form-check mr-4 mb-2">
                                        <input class="form-check-input" type="radio" name="gender" id="edit_gender_other" value="other">
                                        <label class="form-check-label" for="edit_gender_other">Other</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Multiple Email Fields (NEW DYNAMIC STRUCTURE) --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Emails &nbsp; <button type="button" class="btn btn-sm btn-success add-email-row" title="Add Email">+</button></label>
                                <div id="edit-email-container"></div>
                            </div>
                            <div id="email-row-template" class="row mb-2 align-items-center" style="display:none;">
                                <div class="col-8">
                                    <input type="email" name="emails[temp_id][email]" class="form-control email-input" placeholder="Email Address" disabled>
                                    <input type="hidden" name="emails[temp_id][id]" class="email-id-input" value="" disabled> 
                                </div>
                                <div class="col-2 form-check">
                                    <input class="form-check-input is-primary-email" type="radio" name="primary_email_index" value="temp_id" disabled> 
                                    <label class="form-check-label">Primary</label>
                                </div>
                                <div class="col-2 text-right">
                                    <button type="button" class="btn btn-sm btn-danger remove-email-row" title="Remove Email">&times;</button>
                                </div>
                            </div>
                        </div>
                                                
                        {{-- Multiple Phone Fields (NEW DYNAMIC STRUCTURE) --}}
                        <div class="col-md-12">

                            <div class="form-group">
                                <label>Phone Numbers &nbsp; <button type="button" class="btn btn-sm btn-success add-phone-row" title="Add Phone">+</button></label>
                                <div id="edit-phone-container"></div>
                            </div>

                            <div id="phone-row-template" class="row mb-2 align-items-center" style="display:none;">
                                <div class="col-8">
                                    <input type="text" name="phones[temp_id][phone_number]" class="form-control phone-input" placeholder="Phone Number" disabled>
                                    <input type="hidden" name="phones[temp_id][id]" class="phone-id-input" value="" disabled>
                                </div>
                                <div class="col-2 form-check">
                                    <input class="form-check-input is-primary-phone" type="radio" name="primary_phone_index" value="temp_id" disabled>
                                    <label class="form-check-label">Primary</label>
                                </div>
                                <div class="col-2 text-right">
                                    <button type="button" class="btn btn-sm btn-danger remove-phone-row" title="Remove Phone">&times;</button>
                                </div>
                            </div>
                        </div>

                        {{-- Profile Image Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Profile Image</label>
                                <input type="file" name="profile_file" class="form-control">
                                {{-- <div id="current_profile_file_display" class="mt-2"></div> --}}
                            </div>
                        </div>
                        
                        {{-- 6. Additional Document Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Additional Document</label>
                                <input type="file" name="additional_file" class="form-control">
                                {{-- <div id="current_additional_file_display" class="mt-2"></div> --}}
                            </div>
                        </div>
                        
                        {{-- Custom Fields Title Row --}}
                        <div class="col-md-12 mt-3 mb-2">
                            <h5>Custom Fields (Dynamic)</h5>
                            <hr class="mt-0">
                        </div>

                        <div id="edit-custom-fields-container" class="col-md-12">
                            <div class="row custom-field-row-template mb-2 align-items-center" style="display:none;">
                                <div class="col-4"><input type="text" name="custom_field_name[]" class="form-control" placeholder="Field Name"></div>
                                <div class="col-3"><select name="custom_field_type[]" class="form-control field-type-selector">...</select></div>
                                <div class="col-3 field-value-container"><input type="text" name="custom_field_value[]" class="form-control" placeholder="Value"></div>
                                <div class="col-2 text-right">
                                    <button type="button" class="btn btn-sm btn-success add-custom-field-row" title="Add Field">+</button>
                                    <button type="button" class="btn btn-sm btn-danger remove-custom-field-row" title="Remove Field">&times;</button>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>