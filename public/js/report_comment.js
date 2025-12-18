document.addEventListener('DOMContentLoaded', function () {
    const reportModal = document.getElementById('reportCommentModal');
    
    if (reportModal) {
        reportModal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;
            
            const commentId = button.getAttribute('data-id');
            
            const modalInput = reportModal.querySelector('#modal_comment_id');
            if (modalInput) {
                modalInput.value = commentId;
            }
        });
    }
});