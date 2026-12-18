<?php $isTech = ($_GET['gian-hang'] ?? '') === 'cong-nghe'; ?>
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<?php require __DIR__ . "/head.php"; ?>
<body class="bg-phuctech-bg text-phuctech-black antialiased selection:bg-phuctech-black selection:text-white">

<?php
require __DIR__ . '/storefront.php';
require __DIR__ . '/login.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/overlays.php';
require __DIR__ . '/scripts.php';
?>
</body>
</html>
