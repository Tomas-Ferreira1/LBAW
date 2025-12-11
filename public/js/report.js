document.addEventListener('DOMContentLoaded', function () {
    var reportModal = document.getElementById('reportModal');
    
    if (reportModal) {
        reportModal.addEventListener('show.bs.modal', function (event) {
            
            var button = event.relatedTarget;
            
            var id = button.getAttribute('data-id');
            var type = button.getAttribute('data-type'); 

            reportModal.querySelector('#report_id').value = id;
            reportModal.querySelector('#report_type').value = type;
        });
    }
});