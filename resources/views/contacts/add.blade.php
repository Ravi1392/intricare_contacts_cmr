<div id="addContactModal" class="modal fade">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <form id="addContactForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Contact</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                
                <div class="modal-body">
                    <div class="row"> 
                        
                        {{-- Name Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control">
                            </div>
                        </div>
                        
                        {{-- Email Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                        </div>
                        
                        {{-- Phone Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                        </div>
                        
                        {{-- Gender Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gender</label>
                                <div class="d-flex flex-wrap"> 
                                    <div class="form-check mr-4 mb-2"> 
                                        <input class="form-check-input" type="radio" name="gender" id="gender_male" value="male">
                                        <label class="form-check-label" for="gender_male">Male</label>
                                    </div>
                                    <div class="form-check mr-4 mb-2">
                                        <input class="form-check-input" type="radio" name="gender" id="gender_female" value="female">
                                        <label class="form-check-label" for="gender_female">Female</label>
                                    </div>
                                    <div class="form-check mr-4 mb-2">
                                        <input class="form-check-input" type="radio" name="gender" id="gender_other" value="other">
                                        <label class="form-check-label" for="gender_other">Other</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Profile Image Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Profile Image</label>
                                <input type="file" name="profile_file" class="form-control">
                            </div>
                        </div>
                        
                        {{-- Additional Document Field --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Additional Document</label>
                                <input type="file" name="additional_file" class="form-control">
                            </div>
                        </div>
                        
                        {{-- Dynamic Custom Fields will be rendered here --}}

						<div class="col-md-12 mt-3 mb-2">
							<h5>Custom Fields (Dynamic)</h5>
							<hr class="mt-0">
						</div>

						<div id="custom-fields-container" class="col-md-12">
							<div class="row custom-field-row mb-2 align-items-center">
								
								<div class="col-4">
									<input type="text" name="custom_field_name[]" class="form-control" placeholder="Field Name (Ex. Company, Birthday)">
								</div>
                                <div class="col-3">
                                    <select name="custom_field_type[]" class="form-control field-type-selector">
                                        <option value="text">Text</option>
                                        <option value="date">Date</option>
                                    </select>
                                </div>
								<div class="col-3 field-value-container">
									<input type="text" name="custom_field_value[]" class="form-control" placeholder="Value">
								</div>
								<div class="col-2 text-right">
									<button type="button" class="btn btn-sm btn-success add-custom-field-row" title="Add Field">+</button>
									<button type="button" class="btn btn-sm btn-danger remove-custom-field-row" title="Remove Field" style="display:none;">&times;</button>
								</div>
							</div>
						</div>
                        
                    </div>
                </div>
                
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
                    <button type="submit" class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>