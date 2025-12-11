@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div id="ajax-response-message" class="mt-3 mb-3">
        </div>
    </div>
    <div class="table-responsive">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h2>Manage <b>Contacts</b></h2>
                    </div>
                    <div class="col-sm-6 text-right">
                        
                        {{-- Add button --}}
                        <a href="#addContactModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Add New Contact</span></a>
                        {{-- Merge and delete buttons --}}
                        <a href="#mergeContactsModal" id="mergeMultipleBtn" class="btn btn-info disabled" data-toggle="modal" disabled><i class="material-icons">call_merge</i> <span>Merge Selected</span></a> 
                        <a href="#deleteContactsModal" id="deleteMultipleBtn" class="btn btn-danger disabled" data-toggle="modal" disabled><i class="material-icons">&#xE15C;</i> <span>Delete Selected</span></a>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-12">
                    {{-- AJAX Search --}}
                    <div class="d-inline-flex">
                        <input type="text" id="search_name" class="form-control mr-2" placeholder="Search by Name">
                        <input type="text" id="search_email" class="form-control mr-2" placeholder="Search by Email">
                        <select id="search_gender" class="form-control mr-2">
                            <option value="">Filter by Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th><span class="custom-checkbox"><input type="checkbox" id="selectAll"><label for="selectAll"></label></span></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="contactTableBody">
                    <tr><td colspan="6" class="text-center">Loading contacts...</td></tr>
                </tbody>
            </table>

        </div>
    </div>

    {{-- Modals Include --}}
    @include('contacts.add')
    @include('contacts.edit')
    @include('components.delete')
    @include('contacts.contacts_merge')

@endsection