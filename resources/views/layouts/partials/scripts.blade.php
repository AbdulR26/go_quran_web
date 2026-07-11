<!-- Core JS Logic -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const body = document.body;

        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.innerWidth > 991) {
                    body.classList.toggle('sidebar-mini');
                } else {
                    body.classList.toggle('sidebar-active');
                }
            });
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', function() {
                body.classList.remove('sidebar-active');
            });
        }
    });
</script>
