    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        setTimeout(function () {
            document.querySelectorAll('.auto-dismiss-alert').forEach(function (el) {
                var alert = bootstrap.Alert.getOrCreateInstance(el);
                alert.close();
            });
        }, 4000);
    </script>
</body>
</html>
