<?php
// Simple footer include
?>
<footer class="site-footer">
    <div class="container">&copy; <?php echo date('Y'); ?> Feni Polytechnic Institute - Demo clone</div>
</footer>
<script>
    // Simple small script for minor interactions
    document.addEventListener('click', function(e) {
        if (e.target.matches('.card')) e.target.classList.toggle('active');
    });
</script>
</body>

</html>