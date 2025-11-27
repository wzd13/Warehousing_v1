<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$page_title = 'Stock Movements';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = intval($_POST['item_id'] ?? 0);
    $movement_type = $_POST['movement_type'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 0);
    $date = $_POST['date'] ?? date('Y-m-d');
    $reference_note = trim($_POST['reference_note'] ?? '');
    
    if ($item_id <= 0 || empty($movement_type) || $quantity <= 0) {
        $error = 'Please fill all required fields';
    } else {
        try {
            if (addStockMovement($item_id, $movement_type, $quantity, $date, $reference_note)) {
                $success = 'Stock movement recorded successfully';
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

$items = getItems();
include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Stock Movements</h1>
</div>

<div class="card">
    <h2>Add Stock Movement</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="item_id">Item *</label>
                <select id="item_id" name="item_id" required>
                    <option value="">Select an item</option>
                    <?php foreach ($items as $item): ?>
                    <option value="<?php echo $item['id']; ?>">
                        <?php echo htmlspecialchars($item['item_code'] . ' - ' . $item['item_name']); ?>
                        (Stock: <?php echo $item['quantity']; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="movement_type">Movement Type *</label>
                <select id="movement_type" name="movement_type" required>
                    <option value="">Select type</option>
                    <option value="IN">IN</option>
                    <option value="OUT">OUT</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="quantity">Quantity *</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
            </div>
            <div class="form-group">
                <label for="date">Date *</label>
                <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="reference_note">Reference Note</label>
            <textarea id="reference_note" name="reference_note" rows="3" placeholder="Optional note about this movement"></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Record Movement</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>

