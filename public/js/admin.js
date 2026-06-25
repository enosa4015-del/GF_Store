// Admin Dashboard JavaScript

// Toggle sidebar
function toggleSidebar() {
    var sidebar = document.querySelector('.admin-sidebar');
    if (sidebar) {
        sidebar.classList.toggle('collapsed');
    }
}

// Confirm actions with SweetAlert
function confirmAction(message, callback) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: message || 'لا يمكن التراجع عن هذا الإجراء',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، تأكيد',
        cancelButtonText: 'إلغاء',
    }).then(function(result) {
        if (result.isConfirmed && callback) callback();
    });
}

// Auto-dismiss alerts
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            try { var bsAlert = new bootstrap.Alert(alert); bsAlert.close(); } catch(e) {}
        });
    }, 5000);
});

// Image preview before upload
document.querySelectorAll('input[type="file"]').forEach(function(input) {
    input.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = input.closest('.admin-card').querySelector('.image-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.className = 'image-preview mt-2';
                    input.closest('.mb-3').appendChild(preview);
                }
                preview.innerHTML = '<img src="' + e.target.result + '" class="rounded-3" style="max-width: 200px; max-height: 150px; object-fit: cover;">';
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});