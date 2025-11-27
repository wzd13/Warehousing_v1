<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$page_title = 'Edit Item';
$error = '';

$id = intval($_GET['id'] ?? 0);
$item = getItemById($id);

if (!$item) {
    header('Location: /Warehousing_v1/public/items.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_code = trim($_POST['item_code'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'pcs');
    $reorder_level = intval($_POST['reorder_level'] ?? 10);
    
    if (empty($item_code) || empty($item_name)) {
        $error = 'Item code and name are required';
    } else {
        if (updateItem($id, $item_code, $item_name, $category, $location, $quantity, $unit, $reorder_level)) {
            header('Location: /Warehousing_v1/public/items.php?success=1');
            exit();
        } else {
            $error = 'Failed to update item';
        }
    }
    $item = getItemById($id); // Refresh data
}

include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Edit Item</h1>
    <a href="/Warehousing_v1/public/items.php" class="btn btn-secondary">Back to Items</a>
</div>

<div class="card">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="item_code">Item Code *</label>
                <input type="text" id="item_code" name="item_code" required value="<?php echo htmlspecialchars($item['item_code']); ?>">
            </div>
            <div class="form-group">
                <label for="item_name">Item Name *</label>
                <input type="text" id="item_name" name="item_name" required value="<?php echo htmlspecialchars($item['item_name']); ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($item['category']); ?>">
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($item['location']); ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="0" value="<?php echo $item['quantity']; ?>">
            </div>
            <div class="form-group">
                <label for="unit">Unit</label>
                <input type="text" id="unit" name="unit" value="<?php echo htmlspecialchars($item['unit']); ?>">
            </div>
            <div class="form-group">
                <label for="reorder_level">Reorder Level</label>
                <input type="number" id="reorder_level" name="reorder_level" min="0" value="<?php echo $item['reorder_level']; ?>">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Item</button>
            <a href="/Warehousing_v1/public/items.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>

