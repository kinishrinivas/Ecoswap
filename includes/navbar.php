<nav class="navbar">
    <div class="nav-container">
        <a href="home.php" class="nav-brand">🌱 EcoSwap</a>
        
        <ul class="nav-menu">
            <li><a href="home.php">Home</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="add_item.php">Add Item</a></li>
            <li><a href="my_swaps.php">My Swaps</a></li>
            <li><a href="logout.php" class="nav-logout">Logout</a></li>
        </ul>
        
        <div class="nav-user">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>
        </div>
    </div>
</nav>