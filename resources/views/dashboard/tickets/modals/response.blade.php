<!-- Add Response Modal -->
<div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="addResponse">
            <div class="modal-header">
                <h5 class="modal-title" id="responseModalLabel">
                    <i class="fas fa-reply text-primary me-2"></i>Add Response
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dashboard.tickets.addResponse', $ticket) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="type" class="form-label fw-semibold">Response Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="response">Response</option>
                            <option value="solution">Solution</option>
                            <option value="clarification">Clarification Request</option>
                            <option value="update">Status Update</option>
                            <option value="internal_note">Internal Note</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="message" name="message" rows="6" 
                                  placeholder="Enter your response or notes here..." required></textarea>
                        <div class="form-text">This will be your response to the ticket.</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="is_visible_to_reporter" class="form-label fw-semibold">Visibility</label>
                                <select class="form-select" id="is_visible_to_reporter" name="is_visible_to_reporter" required>
                                    <option value="1">Visible to Reporter</option>
                                    <option value="0">Internal Only</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="send_email" class="form-label fw-semibold">Email Notification</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="send_email" name="send_email" value="1" checked>
                                    <label class="form-check-label" for="send_email">
                                        Send email to reporter (only if visible)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>Send Response
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const visibilitySelect = document.getElementById('is_visible_to_reporter');
    const sendEmailCheckbox = document.getElementById('send_email');
    
    function toggleEmailOption() {
        if (visibilitySelect.value === '0') {
            sendEmailCheckbox.checked = false;
            sendEmailCheckbox.disabled = true;
            sendEmailCheckbox.parentElement.style.opacity = '0.5';
        } else {
            sendEmailCheckbox.disabled = false;
            sendEmailCheckbox.parentElement.style.opacity = '1';
        }
    }
    
    visibilitySelect.addEventListener('change', toggleEmailOption);
    toggleEmailOption(); // Initial check
});
</script>