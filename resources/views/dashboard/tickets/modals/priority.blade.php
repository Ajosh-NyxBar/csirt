<!-- Change Priority Modal -->
<div class="modal fade" id="priorityModal" tabindex="-1" aria-labelledby="priorityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="priorityModalLabel">
                    <i class="fas fa-flag text-primary me-2"></i>Change Priority
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dashboard.tickets.update', $ticket->ticket_number) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Priority</label>
                        <div>
                            <span class="{{ $ticket->priority_badge }}">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_priority" class="form-label fw-semibold">New Priority <span class="text-danger">*</span></label>
                        <select class="form-select" id="new_priority" name="priority" required>
                            <option value="">Select Priority</option>
                            <option value="low" {{ $ticket->priority == 'low' ? 'disabled' : '' }}>
                                Low Priority
                                @if($ticket->priority == 'low') (Current) @endif
                            </option>
                            <option value="medium" {{ $ticket->priority == 'medium' ? 'disabled' : '' }}>
                                Medium Priority
                                @if($ticket->priority == 'medium') (Current) @endif
                            </option>
                            <option value="high" {{ $ticket->priority == 'high' ? 'disabled' : '' }}>
                                High Priority
                                @if($ticket->priority == 'high') (Current) @endif
                            </option>
                            <option value="critical" {{ $ticket->priority == 'critical' ? 'disabled' : '' }}>
                                Critical Priority
                                @if($ticket->priority == 'critical') (Current) @endif
                            </option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="priority_reason" class="form-label fw-semibold">Reason for Change <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="priority_reason" name="priority_change_reason" rows="3" 
                                  placeholder="Explain why the priority is being changed..." required></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notify_priority_change" name="notify_priority_change" value="1" checked>
                        <label class="form-check-label" for="notify_priority_change">
                            Notify reporter and assigned user of priority change
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Priority
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
