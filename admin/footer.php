            </div> <!-- End Main Content -->
        </div> <!-- End Row -->
    </div> <!-- End Container -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set active class on sidebar links based on current URL
        document.addEventListener("DOMContentLoaded", function() {
            let currentUrl = window.location.pathname.split("/").pop();
            if (currentUrl == '') currentUrl = 'index.php';
            
            let links = document.querySelectorAll('.sidebar a');
            links.forEach(function(link) {
                link.classList.remove('active');
                if (link.getAttribute('href') === currentUrl) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
