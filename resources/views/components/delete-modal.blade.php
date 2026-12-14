{{--
    A Bootstrap pop-up that asks "Are you sure?" before deleting something.
    It stays hidden until a button opens it with:
        data-bs-toggle="modal" and data-bs-target pointing to this modal's id

    Props:   id     = a unique id (the button uses it to find this modal)
             action = the URL the DELETE form is sent to
             title  = the heading of the pop-up
    Slot:    the message (the text between the opening and closing tags)
--}}
@props(['id', 'action', 'title' => 'Are you sure?'])

{{-- text-start: if the modal sits inside a right-aligned table cell, keep its text left-aligned --}}
<div class="modal fade text-start" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                {{ $slot }}
            </div>

            <div class="modal-footer">
                {{-- data-bs-dismiss="modal" closes the pop-up without doing anything --}}
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>

                {{-- The same DELETE form as before, now inside the pop-up --}}
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
