<div class="modal fade" id="reportCommentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('report.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">Report Comment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Please describe the issue with this comment.</p>
                    
                    
                    <input type="hidden" name="type" value="comment">
                    <input type="hidden" name="id" id="modal_comment_id">

                    <div class="mb-3">
                        <label for="reason" class="form-label fw-bold">Reason</label>
                        <textarea name="reason" id="reason" class="form-control" rows="4" placeholder="e.g., Harassment, spam, etc." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>