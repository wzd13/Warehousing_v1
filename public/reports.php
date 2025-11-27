<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$page_title = 'Reports';

$item_id = !empty($_GET['item_id']) ? intval($_GET['item_id']) : null;
$movement_type = $_GET['movement_type'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

$movements = getStockMovements($item_id, $movement_type ?: null, $date_from ?: null, $date_to ?: null);
$items = getItems();

// Calculate totals
$total_in = 0;
$total_out = 0;
foreach ($movements as $movement) {
    if ($movement['movement_type'] === 'IN') {
        $total_in += $movement['quantity'];
    } else {
        $total_out += $movement['quantity'];
    }
}

include __DIR__ . '/../templates/header.php';
?>

<div class="page-header">
    <h1>Reports</h1>
</div>

<div class="card">
    <h2>Filter Stock Movements</h2>
    <form method="GET" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="item_id">Item</label>
                <select id="item_id" name="item_id">
                    <option value="">All Items</option>
                    <?php foreach ($items as $item): ?>
                    <option value="<?php echo $item['id']; ?>" <?php echo $item_id == $item['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($item['item_code'] . ' - ' . $item['item_name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="movement_type">Movement Type</label>
                <select id="movement_type" name="movement_type">
                    <option value="">All Types</option>
                    <option value="IN" <?php echo $movement_type === 'IN' ? 'selected' : ''; ?>>IN</option>
                    <option value="OUT" <?php echo $movement_type === 'OUT' ? 'selected' : ''; ?>>OUT</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="date_from">Date From</label>
                <input type="date" id="date_from" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
            </div>
            <div class="form-group">
                <label for="date_to">Date To</label>
                <input type="date" id="date_to" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/Warehousing_v1/public/reports.php" class="btn btn-secondary">Clear</a>
        </div>
    </form>
</div>

<div class="card">
    <h2>Stock Movement Report</h2>
    
    <div class="stats-grid" style="margin-bottom: 20px;">
        <div class="stat-card">
            <div class="stat-content">
                <h3>Total IN</h3>
                <p class="stat-number"><?php echo $total_in; ?></p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <h3>Total OUT</h3>
                <p class="stat-number"><?php echo $total_out; ?></p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-content">
                <h3>Net Movement</h3>
                <p class="stat-number"><?php echo $total_in - $total_out; ?></p>
            </div>
        </div>
    </div>
    
    <?php if (empty($movements)): ?>
        <p>No movements found matching the criteria.</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Item Code</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Reference Note</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movements as $movement): ?>
            <tr>
                <td><?php echo htmlspecialchars($movement['date']); ?></td>
                <td><?php echo htmlspecialchars($movement['item_code']); ?></td>
                <td><?php echo htmlspecialchars($movement['item_name']); ?></td>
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

