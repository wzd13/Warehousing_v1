<?php
require_once __DIR__ . '/../db/config.php';

// Get all items with optional search
function getItems($search = '') {
    $conn = getDBConnection();
    $search = '%' . $search . '%';
    
    $sql = "SELECT * FROM items WHERE 
            item_name LIKE ? OR 
            item_code LIKE ? OR 
            category LIKE ?
            ORDER BY item_name";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    return $items;
}

// Get item by ID
function getItemById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Add new item
function addItem($item_code, $item_name, $category, $location, $quantity, $unit, $reorder_level) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO items (item_code, item_name, category, location, quantity, unit, reorder_level) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisi", $item_code, $item_name, $category, $location, $quantity, $unit, $reorder_level);
    return $stmt->execute();
}

// Update item
function updateItem($id, $item_code, $item_name, $category, $location, $quantity, $unit, $reorder_level) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE items SET item_code = ?, item_name = ?, category = ?, location = ?, quantity = ?, unit = ?, reorder_level = ? WHERE id = ?");
    $stmt->bind_param("ssssisii", $item_code, $item_name, $category, $location, $quantity, $unit, $reorder_level, $id);
    return $stmt->execute();
}

// Delete item
function deleteItem($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Get stock movements with filters
function getStockMovements($item_id = null, $movement_type = null, $date_from = null, $date_to = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT sm.*, i.item_code, i.item_name 
            FROM stock_movements sm 
            JOIN items i ON sm.item_id = i.id 
            WHERE 1=1";
    $params = [];
    $types = '';
    
    if ($item_id) {
        $sql .= " AND sm.item_id = ?";
        $params[] = $item_id;
        $types .= 'i';
    }
    
    if ($movement_type) {
        $sql .= " AND sm.movement_type = ?";
        $params[] = $movement_type;
        $types .= 's';
    }
    
    if ($date_from) {
        $sql .= " AND sm.date >= ?";
        $params[] = $date_from;
        $types .= 's';
    }
    
    if ($date_to) {
        $sql .= " AND sm.date <= ?";
        $params[] = $date_to;
        $types .= 's';
    }
    
    $sql .= " ORDER BY sm.date DESC, sm.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $movements = [];
    while ($row = $result->fetch_assoc()) {
        $movements[] = $row;
    }
    
    return $movements;
}

// Add stock movement
function addStockMovement($item_id, $movement_type, $quantity, $date, $reference_note) {
    $conn = getDBConnection();
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get current quantity
        $item = getItemById($item_id);
        if (!$item) {
            throw new Exception("Item not found");
        }
        
        $new_quantity = $item['quantity'];
        if ($movement_type === 'IN') {
            $new_quantity += $quantity;
        } else { // OUT
            $new_quantity -= $quantity;
            if ($new_quantity < 0) {
                throw new Exception("Insufficient stock. Available: " . $item['quantity']);
            }
        }
        
        // Insert movement
        $stmt = $conn->prepare("INSERT INTO stock_movements (item_id, movement_type, quantity, date, reference_note) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isiss", $item_id, $movement_type, $quantity, $date, $reference_note);
        $stmt->execute();
        
        // Update item quantity
        $stmt = $conn->prepare("UPDATE items SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_quantity, $item_id);
        $stmt->execute();
        
        $conn->commit();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

// Get dashboard statistics
function getDashboardStats() {
    $conn = getDBConnection();
    
    $stats = [];
    
    // Total items
    $result = $conn->query("SELECT COUNT(*) as total FROM items");
    $stats['total_items'] = $result->fetch_assoc()['total'];
    
    // Low stock items (quantity < reorder_level)
    $result = $conn->query("SELECT COUNT(*) as total FROM items WHERE quantity <= reorder_level");
    $stats['low_stock'] = $result->fetch_assoc()['total'];
    
    // Low stock items list
    $result = $conn->query("SELECT * FROM items WHERE quantity <= reorder_level ORDER BY quantity ASC");
    $stats['low_stock_items'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['low_stock_items'][] = $row;
    }
    
    return $stats;
}
?>

