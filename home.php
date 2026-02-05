<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all available items (excluding user's own items)
$stmt = $conn->prepare("
    SELECT i.*, u.username, u.full_name 
    FROM items i 
    JOIN users u ON i.user_id = u.user_id 
    WHERE i.status = 'available' AND i.user_id != ?
    ORDER BY i.created_at DESC
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - EcoSwap</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Available Items for Swap</h1>
            <p>Browse items from other users and request a swap</p>
        </div>
        
        <div class="items-grid">
            <?php if (count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <div class="item-image">
                            <?php if ($item['image_path']): ?>
                                <img src="<?php echo $item['image_path']; ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php else: ?>
                                <div class="no-image">📦</div>
                            <?php endif; ?>
                        </div>
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                            <p class="item-description"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="item-meta">
                                <span class="badge"><?php echo htmlspecialchars($item['condition_status']); ?></span>
                                <span class="badge"><?php echo htmlspecialchars($item['category']); ?></span>
                            </div>
                            <p class="item-owner">by <?php echo htmlspecialchars($item['username']); ?></p>
                            <a href="swap_request.php?item_id=<?php echo $item['item_id']; ?>" class="btn btn-primary btn-sm">Request Swap</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No items available for swap at the moment.</p>
                    <p>Be the first to <a href="add_item.php">add an item</a>!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>