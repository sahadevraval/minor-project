// =====================================================
// TTMS — Custom JavaScript
// =====================================================
// Contains: Sidebar toggle, delete confirmation, and
// helper functions used across the admin panel.
// =====================================================

// --- Sidebar Toggle (for mobile/small screens) ---
// When the hamburger menu button is clicked, show/hide the sidebar
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside of it (on mobile)
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
});

// --- Delete Confirmation using SweetAlert2 ---
// Call this function when a delete button is clicked.
// It shows a confirmation dialog before deleting.
// Usage in HTML: onclick="confirmDelete(deleteUrl)"
function confirmDelete(deleteUrl) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // If user clicks "Yes", redirect to the delete URL
            window.location.href = deleteUrl;
        }
    });
}

// --- Search/Filter Table Rows ---
// Simple client-side search for tables
// Usage: <input type="text" onkeyup="searchTable('tableId', this.value)">
function searchTable(tableId, query) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    const lowerQuery = query.toLowerCase();

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;

        for (let j = 0; j < cells.length; j++) {
            if (cells[j].textContent.toLowerCase().indexOf(lowerQuery) > -1) {
                found = true;
                break;
            }
        }

        rows[i].style.display = found ? '' : 'none';
    }
}
