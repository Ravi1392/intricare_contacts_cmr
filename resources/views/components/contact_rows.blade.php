@forelse ($contacts as $contact)
<tr data-contact-id="{{ $contact->id }}" class="{{ $contact->is_merged ? 'table-warning' : '' }}">
    <td>
        @if ($contact->is_merged)
            <i class="fa fa-check-circle text-success" title="Merged"></i>
        @else
            <span class="custom-checkbox">
                <input type="checkbox" id="checkbox{{ $contact->id }}" name="options[]" value="{{ $contact->id }}">
                <label for="checkbox{{ $contact->id }}"></label>
            </span>
        @endif
        
    </td>
    <td>{{ $contact->name }}</td>
    
    <td>
        @php
            $emails = $contact->emails->pluck('email')->toArray();
            $phones = $contact->phones->pluck('phone_number')->toArray();
        @endphp

        @if(count($emails) > 0)
            <span>{{ $emails[0] }}</span>
            @if(count($emails) > 1)
                <small class="text-muted"> (+{{ count($emails)-1 }} more)</small>
            @endif
        @else
            N/A
        @endif
    </td>
    <td>
        @if(count($phones) > 0)
            <span>{{ $phones[0] }}</span>
            @if(count($phones) > 1)
                <small class="text-muted"> (+{{ count($phones)-1 }} more)</small>
            @endif
        @else
            N/A
        @endif
    </td>
    <td>{{ $contact->gender }}</td>
    <td>

        @if ($contact->is_merged)
            <span class="badge badge-secondary">Data Merged</span>
        @else
            <a href="#editContactModal" class="edit" data-toggle="modal" data-id="{{ $contact->id }}"><i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i></a>
            <a href="#deleteContactsModal" class="delete" data-toggle="modal" data-id="{{ $contact->id }}"><i class="material-icons" data-toggle="tooltip" title="Delete">&#xE872;</i></a>
        @endif

    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center">No contacts found.</td>
</tr>
@endforelse