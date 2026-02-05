<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's items
$stmt = $conn->prepare("SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_items = $stmt->fetchAll();

// Fetch user info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_info = $stmt->fetch();

// Handle item deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $item_id = intval($_GET['delete']);
    $delete_stmt = $conn->prepare("DELETE FROM items WHERE item_id = ? AND user_id = ?");
    $delete_stmt->execute([$item_id, $user_id]);
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - EcoSwap</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="profile-header">
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user_info['full_name']); ?></h1>
                <p>@<?php echo htmlspecialchars($user_info['username']); ?></p>
                <p><?php echo htmlspecialchars($user_info['email']); ?></p>
                <?php if ($user_info['phone']): ?>
                    <p>📱 <?php echo htmlspecialchars($user_info['phone']); ?></p>
                <?php endif; ?>
            </div>
            <div class="profile-actions">
                <a href="add_item.php" class="btn btn-primary">+ Add Item</a>
            </div>
        </div>
        
        <h2>My Items</h2>
        
        <div class="items-grid">
            <?php if (count($my_items) > 0): ?>
                <?php foreach ($my_items as $item): ?>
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
                                <span class="badge badge-<?php echo $item['status']; ?>"><?php echo htmlspecialchars($item['status']); ?></span>
                            </div>
                            <div class="item-actions">
                                <a href="?delete=<?php echo $item['item_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>You haven't added any items yet.</p>
                    <a href="add_item.php" class="btn btn-primary">Add Your First Item</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>