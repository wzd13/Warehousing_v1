<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$page_title = 'Dashboard';
$stats = getDashboardStats();

include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
</div>

<?php if (isAdmin()): ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-content">
            <h3>Total Items</h3>
            <p class="stat-number"><?php echo $stats['total_items']; ?></p>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon">⚠️</div>
        <div class="stat-content">
            <h3>Low Stock Items</h3>
            <p class="stat-number"><?php echo $stats['low_stock']; ?></p>
        </div>
    </div>
</div>

<?php if ($stats['low_stock'] > 0): ?>
<div class="card">
    <h2>Low Stock Alert</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Current Quantity</th>
                <th>Reorder Level</th>
                <th>Unit</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats['low_stock_items'] as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['item_code']); ?></td>
                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                <td><?php echo htmlspecialchars($item['category']); ?></td>
                <td><span class="badge badge-warning"><?php echo $item['quantity']; ?></span></td>
                <td><?php echo $item['reorder_level']; ?></td>
                <td><?php echo htmlspecialchars($item['unit']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php else: ?>
<div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>You are logged in as a <strong>User</strong>. You can view items and stock movements.</p>
    <p><a href="/Warehousing_v1/public/items.php" class="btn btn-primary">View Items</a></p>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>

