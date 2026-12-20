</main>
<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> <?= APP_NAME ?> &middot; Plataforma Web y Móvil (PWA)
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
