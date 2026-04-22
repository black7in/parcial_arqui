</main>
<footer class="bg-dark text-white-50 text-center py-3 mt-5">
    <small>&copy; <?= date('Y') ?> UAGRM – Universidad Autónoma Gabriel René Moreno</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<?php if (isset($_SESSION['flash'])):
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $icon = htmlspecialchars($f['type']);
    $msg  = htmlspecialchars($f['msg']);
?>
<script>
Swal.fire({
    icon: '<?= $icon ?>',
    title: '<?= $msg ?>',
    timer: 3000,
    showConfirmButton: false,
    toast: true,
    position: 'top-end'
});
</script>
<?php endif; ?>
</body>
</html>
