<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if (!isset($_GET['item_id'])) {
    header("Location: home.php");
    exit();
}

$item_id = intval($_GET['item_id']);

// Fetch the item details
$stmt = $conn->prepare("
    SELECT i.*, u.username, u.full_name 
    FROM items i 
    JOIN users u ON i.user_id = u.user_id 
    WHERE i.item_id = ?
");
$stmt->execute([$item_id]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: home.php");
    exit();
}

// Fetch user's available items
$stmt = $conn->prepare("SELECT * FROM items WHERE user_id = ? AND status = 'available'");
$stmt->execute([$user_id]);
$my_items = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $my_item_id = intval($_POST['my_item_id']);
    $message = trim($_POST['message']);
    
    if (empty($my_item_id)) {
        $error = 'Please select an item to swap';
    } else {
        // Insert swap request
        $stmt = $conn->prepare("
            INSERT INTO swap_requests (requester_id, requester_item_id, owner_id, owner_item_id, message) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $owner_id = $item['user_id'];
        
        if ($stmt->execute([$user_id, $my_item_id, $owner_id, $item_id, $message])) {
            $success = 'Swap request sent successfully!';
            header("refresh:2;url=home.php");
        } else {
            $error = 'Failed to send swap request.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Swap - EcoSwap</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Request Swap</h1>
        </div>
        
        <div class="swap-container">
            <div class="swap-item-display">
                <h3>Item You Want</h3>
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
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <p>Owner: <?php echo htmlspecialchars($item['username']); ?></p>
                    </div>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="swap-form">
                <h3>Select Your Item to Offer</h3>
                
                <?php if (count($my_items) > 0): ?>
                    <div class="form-group">
                        <label>Your Item</label>
                        <select name="my_item_id" required>
                            <option value="">-- Select an item --</option>
                            <?php foreach ($my_items as $my_item): ?>
                                <option value="<?php echo $my_item['item_id']; ?>">
                                    <?php echo htmlspecialchars($my_item['item_name']); ?> 
                                    (<?php echo htmlspecialchars($my_item['condition_status']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Message (Optional)</label>
                        <textarea name="message" rows="4" placeholder="Add a message to the owner..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Send Swap Request</button>
                        <a href="home.php" class="btn btn-secondary">Cancel</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        You don't have any available items to swap. 
                        <a href="add_item.php">Add an item first</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>