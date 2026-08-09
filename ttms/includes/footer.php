    </div><!-- /.content-wrapper -->
</div><!-- /.main-content -->
</div><!-- /#page-wrapper -->

<!-- =====================================================
     FOOTER — Included at the bottom of every admin page
     Contains: JS libraries and closing tags
     ===================================================== -->

<!-- Bootstrap 5 JS Bundle (includes Popper for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 (for beautiful confirmation dialogs) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Our custom JavaScript -->
<script src="/ttms/assets/js/script.js"></script>

<?php
// If there's a success message in session, show it with SweetAlert
if (isset($_SESSION['success_msg'])) {
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '" . addslashes($_SESSION['success_msg']) . "',
            timer: 2500,
            showConfirmButton: false
        });
    </script>";
    // Clear the message so it doesn't show again on refresh
    unset($_SESSION['success_msg']);
}

// If there's an error message in session, show it with SweetAlert
if (isset($_SESSION['error_msg'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '" . addslashes($_SESSION['error_msg']) . "',
            timer: 3000,
            showConfirmButton: true
        });
    </script>";
    unset($_SESSION['error_msg']);
}
?>

</body>
</html>
