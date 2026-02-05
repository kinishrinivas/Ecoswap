<?php
require_once 'config.php';

$table = $_GET['table'] ?? 'users';
$search = $_GET['search'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer - EcoSwap</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { 
            color: #2c3e50; 
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #3498db;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 { color: #3498db; margin-bottom: 10px; }
        .stat-card .count { font-size: 2rem; font-weight: bold; color: #2c3e50; }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .tab {
            padding: 12px 24px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: all 0.3s;
        }
        .tab:hover { background: #ecf0f1; }
        .tab.active { 
            background: #3498db; 
            color: white; 
            border-color: #3498db;
        }
        .search-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .search-box input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        tr:hover { background: #f8f9fa; }
        tr:nth-child(even) { background: #fafafa; }
        .empty { 
            text-align: center; 
            padding: 40px; 
            color: #7f8c8d;
            font-size: 18px;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-available { background: #d5f4e6; color: #27ae60; }
        .badge-swapped { background: #fadbd8; color: #e74c3c; }
        .badge-pending { background: #fef5e7; color: #f39c12; }
        .badge-accepted { background: #d5f4e6; color: #27ae60; }
        .badge-rejected { background: #fadbd8; color: #e74c3c; }
        .badge-completed { background: #d6eaf8; color: #2e86de; }
        .actions {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #229954; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .truncate {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .timestamp { color: #7f8c8d; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Database Viewer</h1>
        
        <?php
        // Get statistics
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
            $users_count = $stmt->fetch()['count'];
            
            $stmt = $conn->query("SELECT COUNT(*) as count FROM items");
            $items_count = $stmt->fetch()['count'];
            
            $stmt = $conn->query("SELECT COUNT(*) as count FROM swap_requests");
            $swaps_count = $stmt->fetch()['count'];
            
            $stmt = $conn->query("SELECT COUNT(*) as count FROM items WHERE status = 'available'");
            $available_count = $stmt->fetch()['count'];
        ?>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="count"><?php echo $users_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Items</h3>
                <div class="count"><?php echo $items_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Available Items</h3>
                <div class="count"><?php echo $available_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Swap Requests</h3>
                <div class="count"><?php echo $swaps_count; ?></div>
            </div>
        </div>
        
        <?php } catch (Exception $e) { ?>
            <p style="color: red;">Error loading statistics: <?php echo $e->getMessage(); ?></p>
        <?php } ?>
        
        <div class="tabs">
            <a href="?table=users" class="tab <?php echo $table === 'users' ? 'active' : ''; ?>">👥 Users</a>
            <a href="?table=items" class="tab <?php echo $table === 'items' ? 'active' : ''; ?>">📦 Items</a>
            <a href="?table=swap_requests" class="tab <?php echo $table === 'swap_requests' ? 'active' : ''; ?>">🔄 Swap Requests</a>
        </div>
        
        <div class="search-box">
            <form method="GET">
                <input type="hidden" name="table" value="<?php echo htmlspecialchars($table); ?>">
                <input type="text" name="search" placeholder="Search in this table..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>
        
        <div class="actions">
            <a href="login.php" class="btn btn-primary">🏠 Go to App</a>
            <a href="test_integration.php" class="btn btn-success">🧪 Run Tests</a>
            <a href="?table=<?php echo $table; ?>&refresh=1" class="btn btn-primary">🔄 Refresh</a>
        </div>
        
        <div class="table-container">
            <?php
            try {
                // Build query based on table
                if ($table === 'users') {
                    $query = "SELECT * FROM users";
                    if ($search) {
                        $query .= " WHERE username LIKE :search OR email LIKE :search OR full_name LIKE :search";
                    }
                    $query .= " ORDER BY created_at DESC";
                    
                    $stmt = $conn->prepare($query);
                    if ($search) {
                        $stmt->execute(['search' => "%$search%"]);
                    } else {
                        $stmt->execute();
                    }
                    $results = $stmt->fetchAll();
                    
                    if (count($results) > 0) {
                        echo "<table>";
                        echo "<tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Created At</th>
                              </tr>";
                        foreach ($results as $row) {
                            echo "<tr>";
                            echo "<td>{$row['user_id']}</td>";
                            echo "<td><strong>{$row['username']}</strong></td>";
                            echo "<td>{$row['email']}</td>";
                            echo "<td>{$row['full_name']}</td>";
                            echo "<td>{$row['phone']}</td>";
                            echo "<td class='timestamp'>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<div class='empty'>No users found</div>";
                    }
                    
                } elseif ($table === 'items') {
                    $query = "SELECT i.*, u.username FROM items i 
                              JOIN users u ON i.user_id = u.user_id";
                    if ($search) {
                        $query .= " WHERE i.item_name LIKE :search OR i.description LIKE :search OR i.category LIKE :search";
                    }
                    $query .= " ORDER BY i.created_at DESC";
                    
                    $stmt = $conn->prepare($query);
                    if ($search) {
                        $stmt->execute(['search' => "%$search%"]);
                    } else {
                        $stmt->execute();
                    }
                    $results = $stmt->fetchAll();
                    
                    if (count($results) > 0) {
                        echo "<table>";
                        echo "<tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Owner</th>
                                <th>Category</th>
                                <th>Condition</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Created At</th>
                              </tr>";
                        foreach ($results as $row) {
                            echo "<tr>";
                            echo "<td>{$row['item_id']}</td>";
                            echo "<td><strong>{$row['item_name']}</strong></td>";
                            echo "<td>{$row['username']}</td>";
                            echo "<td>{$row['category']}</td>";
                            echo "<td>{$row['condition_status']}</td>";
                            echo "<td><span class='badge badge-{$row['status']}'>{$row['status']}</span></td>";
                            echo "<td class='truncate'>{$row['description']}</td>";
                            echo "<td class='timestamp'>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<div class='empty'>No items found</div>";
                    }
                    
                } elseif ($table === 'swap_requests') {
                    $query = "SELECT sr.*, 
                                     u1.username as requester, 
                                     u2.username as owner,
                                     i1.item_name as requester_item,
                                     i2.item_name as owner_item
                              FROM swap_requests sr
                              JOIN users u1 ON sr.requester_id = u1.user_id
                              JOIN users u2 ON sr.owner_id = u2.user_id
                              JOIN items i1 ON sr.requester_item_id = i1.item_id
                              JOIN items i2 ON sr.owner_item_id = i2.item_id";
                    if ($search) {
                        $query .= " WHERE u1.username LIKE :search OR u2.username LIKE :search OR sr.message LIKE :search";
                    }
                    $query .= " ORDER BY sr.created_at DESC";
                    
                    $stmt = $conn->prepare($query);
                    if ($search) {
                        $stmt->execute(['search' => "%$search%"]);
                    } else {
                        $stmt->execute();
                    }
                    $results = $stmt->fetchAll();
                    
                    if (count($results) > 0) {
                        echo "<table>";
                        echo "<tr>
                                <th>ID</th>
                                <th>Requester</th>
                                <th>Requester Item</th>
                                <th>Owner</th>
                                <th>Owner Item</th>
                                <th>Status</th>
                                <th>Message</th>
                                <th>Created At</th>
                              </tr>";
                        foreach ($results as $row) {
                            echo "<tr>";
                            echo "<td>{$row['swap_id']}</td>";
                            echo "<td><strong>{$row['requester']}</strong></td>";
                            echo "<td>{$row['requester_item']}</td>";
                            echo "<td><strong>{$row['owner']}</strong></td>";
                            echo "<td>{$row['owner_item']}</td>";
                            echo "<td><span class='badge badge-{$row['status']}'>{$row['status']}</span></td>";
                            echo "<td class='truncate'>{$row['message']}</td>";
                            echo "<td class='timestamp'>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<div class='empty'>No swap requests found</div>";
                    }
                }
                
            } catch (Exception $e) {
                echo "<div class='empty' style='color: red;'>Error: " . $e->getMessage() . "</div>";
            }
            ?>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3>Database Information</h3>
            <p><strong>Database File:</strong> <?php echo DB_FILE; ?></p>
            <p><strong>File Size:</strong> <?php echo file_exists(DB_FILE) ? number_format(filesize(DB_FILE)) . ' bytes' : 'N/A'; ?></p>
            <p><strong>Last Modified:</strong> <?php echo file_exists(DB_FILE) ? date('M d, Y H:i:s', filemtime(DB_FILE)) : 'N/A'; ?></p>
        </div>
    </div>
</body>
</html>
