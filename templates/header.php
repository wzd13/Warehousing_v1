<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Warehouse System'; ?></title>
    <link rel="stylesheet" href="/Warehousing_v1/public/css/style.css">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Warehouse System</h2>
            </div>
            <div class="nav-menu">
                <a href="/Warehousing_v1/public/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/Warehousing_v1/public/items.php" class="nav-link">Items</a>
                <?php if (isAdmin()): ?>
                <a href="/Warehousing_v1/public/movements.php" class="nav-link">Stock Movements</a>
                <a href="/Warehousing_v1/public/reports.php" class="nav-link">Reports</a>
                <?php endif; ?>
                <span class="nav-user"><?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
                <a href="/Warehousing_v1/public/logout.php" class="nav-link logout">Logout</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <main class="container">

