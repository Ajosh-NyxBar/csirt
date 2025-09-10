<!-- Assign Ticket Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">
                    <i class="fas fa-user-plus text-primary me-2"></i>Assign Ticket
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assign_to" class="form-label fw-semibold">Assign To</label>
                        <select class="form-select" id="assign_to" name="assigned_to" required>
                            <option value="">Select User</option>
                            @if(isset($users))
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="assign_note" class="form-label fw-semibold">Assignment Note</label>
                        <textarea class="form-control" id="assign_note" name="assignment_note" rows="3" 
                                  placeholder="Optional note about the assignment..."></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notify_assignee" name="notify_assignee" value="1" checked>
                        <label class="form-check-label" for="notify_assignee">
                            Send email notification to assignee
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i>Assign Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
