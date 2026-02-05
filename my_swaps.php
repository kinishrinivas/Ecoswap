<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle status updates
if (isset($_GET['action']) && isset($_GET['swap_id'])) {
    $swap_id = intval($_GET['swap_id']);
    $action = $_GET['action'];
    
    if ($action === 'accept') {
        $stmt = $conn->prepare("UPDATE swap_requests SET status = 'accepted' WHERE swap_id = ? AND owner_id = ?");
        $stmt->execute([$swap_id, $user_id]);
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE swap_requests SET status = 'rejected' WHERE swap_id = ? AND owner_id = ?");
        $stmt->execute([$swap_id, $user_id]);
    }
    header("Location: my_swaps.php");
    exit();
}

// Fetch received swap requests
$stmt = $conn->prepare("
    SELECT sr.*, 
           u1.username as requester_name, 
           i1.item_name as requester_item_name,
           i2.item_name as my_item_name
    FROM swap_requests sr
    JOIN users u1 ON sr.requester_id = u1.user_id
    JOIN items i1 ON sr.requester_item_id = i1.item_id
    JOIN items i2 ON sr.owner_item_id = i2.item_id
    WHERE sr.owner_id = ?
    ORDER BY sr.created_at DESC
");
$stmt->execute([$user_id]);
$received_requests = $stmt->fetchAll();

// Fetch sent swap requests
$stmt = $conn->prepare("
    SELECT sr.*, 
           u1.username as owner_name, 
           i1.item_name as my_item_name,
           i2.item_name as owner_item_name
    FROM swap_requests sr
    JOIN users u1 ON sr.owner_id = u1.user_id
    JOIN items i1 ON sr.requester_item_id = i1.item_id
    JOIN items i2 ON sr.owner_item_id = i2.item_id
    WHERE sr.requester_id = ?
    ORDER BY sr.created_at DESC
");
$stmt->execute([$user_id]);
$sent_requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Swaps - EcoSwap</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>My Swap Requests</h1>
        
        <div class="swap-sections">
            <section class="swap-section">
                <h2>Received Requests</h2>
                <?php if (count($received_requests) > 0): ?>
                    <div class="swap-list">
                        <?php foreach ($received_requests as $swap): ?>
                            <div class="swap-card">
                                <div class="swap-info">
                                    <h3><?php echo htmlspecialchars($swap['requester_name']); ?> wants to swap</h3>
                                    <p><strong>Their item:</strong> <?php echo htmlspecialchars($swap['requester_item_name']); ?></p>
                                    <p><strong>Your item:</strong> <?php echo htmlspecialchars($swap['my_item_name']); ?></p>
                                    <?php if ($swap['message']): ?>
                                        <p><strong>Message:</strong> <?php echo htmlspecialchars($swap['message']); ?></p>
                                    <?php endif; ?>
                                    <p class="swap-date">Requested on <?php echo date('M d, Y', strtotime($swap['created_at'])); ?></p>
                                </div>
                                <div class="swap-status">
                                    <span class="badge badge-<?php echo $swap['status']; ?>"><?php echo ucfirst($swap['status']); ?></span>
                                    <?php if ($swap['status'] === 'pending'): ?>
                                        <div class="swap-actions">
                                            <a href="?action=accept&swap_id=<?php echo $swap['swap_id']; ?>" class="btn btn-success btn-sm">Accept</a>
                                            <a href="?action=reject&swap_id=<?php echo $swap['swap_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="empty-state">No received swap requests yet.</p>
                <?php endif; ?>
            </section>
            
            <section class="swap-section">
                <h2>Sent Requests</h2>
                <?php if (count($sent_requests) > 0): ?>
                    <div class="swap-list">
                        <?php foreach ($sent_requests as $swap): ?>
                            <div class="swap-card">
                                <div class="swap-info">
                                    <h3>Swap request to <?php echo htmlspecialchars($swap['owner_name']); ?></h3>
                                    <p><strong>Your item:</strong> <?php echo htmlspecialchars($swap['my_item_name']); ?></p>
                                    <p><strong>Their item:</strong> <?php echo htmlspecialchars($swap['owner_item_name']); ?></p>
                                    <?php if ($swap['message']): ?>
                                        <p><strong>Message:</strong> <?php echo htmlspecialchars($swap['message']); ?></p>
                                    <?php endif; ?>
                                    <p class="swap-date">Sent on <?php echo date('M d, Y', strtotime($swap['created_at'])); ?></p>
                                </div>
                                <div class="swap-status">
                                    <span class="badge badge-<?php echo $swap['status']; ?>"><?php echo ucfirst($swap['status']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="empty-state">You haven't sent any swap requests yet.</p>
                <?php endif; ?>
            </section>
        </div>
    </div>
</body>
</html>