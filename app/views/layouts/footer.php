</main>
<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <small>
            &copy; <?= date('Y') ?>
            <i class="bi bi-trophy-fill text-warning mx-1"></i>
            <strong>Atlas Performance Club</strong> &middot; Washington Nieto Web
        </small>
    </div>
</footer>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>/js/app.js"></script>

<?php if (!empty($_SESSION['flash_success'])): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Listo!',
        text: <?= json_encode($_SESSION['flash_success']) ?>,
        confirmButtonColor: '#111827'
    });
</script>
<?php unset($_SESSION['flash_success']); endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Atención',
        text: <?= json_encode($_SESSION['flash_error']) ?>,
        confirmButtonColor: '#dc3545'
    });
</script>
<?php unset($_SESSION['flash_error']); endif; ?>

</body>
</html>
