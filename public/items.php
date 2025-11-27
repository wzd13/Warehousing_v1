<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$page_title = 'Items';
$search = $_GET['search'] ?? '';
$items = getItems($search);

include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Items</h1>
    <?php if (isAdmin()): ?>
    <a href="/Warehousing_v1/public/add_item.php" class="btn btn-primary">Add New Item</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="search-bar">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by name, code, or category..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
            <a href="/Warehousing_v1/public/items.php" class="btn btn-link">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Location</th>
                <th>Quantity</th>
                <th>Unit</th>
                <th>Reorder Level</th>
                <?php if (isAdmin()): ?>
                <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
            <tr>
                <td colspan="<?php echo isAdmin() ? '8' : '7'; ?>" class="text-center">No items found</td>
            </tr>
            <?php else: ?>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['item_code']); ?></td>
                <td><a href="/Warehousing_v1/public/item_details.php?id=<?php echo $item['id']; ?>" class="link"><?php echo htmlspecialchars($item['item_name']); ?></a></td>
                <td><?php echo htmlspecialchars($item['category']); ?></td>
                <td><?php echo htmlspecialchars($item['location']); ?></td>
                <td>
                    <?php 
                    $badge_class = $item['quantity'] <= $item['reorder_level'] ? 'badge-warning' : 'badge-success';
                    ?>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo $item['quantity']; ?></span>
                </td>
                <td><?php echo htmlspecialchars($item['unit']); ?></td>
                <td><?php echo $item['reorder_level']; ?></td>
                <?php if (isAdmin()): ?>
                <td class="actions">
                    <a href="/Warehousing_v1/public/edit_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                    <a href="/Warehousing_v1/public/delete_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>

