<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$item = getItemById($id);

if (!$item) {
    header('Location: /Warehousing_v1/public/items.php');
    exit();
}

$page_title = 'Item Details - ' . htmlspecialchars($item['item_name']);
$movements = getStockMovements($id);

include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Item Details</h1>
    <a href="/Warehousing_v1/public/items.php" class="btn btn-secondary">Back to Items</a>
</div>

<div class="card">
    <h2><?php echo htmlspecialchars($item['item_name']); ?></h2>
    <div class="details-grid">
        <div class="detail-item">
            <strong>Item Code:</strong> <?php echo htmlspecialchars($item['item_code']); ?>
        </div>
        <div class="detail-item">
            <strong>Category:</strong> <?php echo htmlspecialchars($item['category']); ?>
        </div>
        <div class="detail-item">
            <strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?>
        </div>
        <div class="detail-item">
            <strong>Quantity:</strong> 
            <span class="badge <?php echo $item['quantity'] <= $item['reorder_level'] ? 'badge-warning' : 'badge-success'; ?>">
                <?php echo $item['quantity']; ?> <?php echo htmlspecialchars($item['unit']); ?>
            </span>
        </div>
        <div class="detail-item">
            <strong>Reorder Level:</strong> <?php echo $item['reorder_level']; ?>
        </div>
    </div>
</div>

<div class="card">
    <h2>Stock Movement History</h2>
    <?php if (empty($movements)): ?>
        <p>No stock movements recorded.</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Reference Note</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movements as $movement): ?>
            <tr>
                <td><?php echo htmlspecialchars($movement['date']); ?></td>
                <td>
                    <span class="badge <?php echo $movement['movement_type'] === 'IN' ? 'badge-success' : 'badge-danger'; ?>">
                        <?php echo $movement['movement_type']; ?>
                    </span>
                </td>
                <td><?php echo $movement['quantity']; ?></td>
                <td><?php echo htmlspecialchars($movement['reference_note'] ?? '-'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>

