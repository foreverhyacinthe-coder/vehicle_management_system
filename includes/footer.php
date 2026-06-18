<!-- closes .page-wrapper from header/navbar -->

<footer class="bg-light text-center text-muted py-3 mt-5">
    <div class="container">© <?php echo date('Y'); ?> MAGERWA Vehicle Tracking System</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
        sidebar.addEventListener('click', function(e) {
            if (e.target === sidebar) {
                sidebar.classList.remove('open');
            }
        });
    }
});
</script>

</body>
</html>
