    </div><!-- /.main-wrap -->
</div><!-- /.app-layout -->

<script>
// Highlight active nav items
document.querySelectorAll('.nav-item').forEach(function(el) {
    if (el.href === window.location.href) {
        el.classList.add('active');
    }
});
</script>
</body>
</html>
