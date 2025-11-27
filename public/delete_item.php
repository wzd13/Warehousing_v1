<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    deleteItem($id);
}

header('Location: /Warehousing_v1/public/items.php?deleted=1');
exit();
?>

