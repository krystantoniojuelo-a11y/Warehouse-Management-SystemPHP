<?php
// includes/sidebar.php
$active_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div>
        <div class="brand-container">
            <div class="brand-logo">WMS</div>
            <div class="brand-subtitle">Management Desk</div>
        </div>
        
        <ul class="nav-links">
            <li class="nav-item <?php echo ($active_page === 'ManagementDashboard.php') ? 'active' : ''; ?>">
                <a href="ManagementDashboard.php"><span class="nav-icon">📊</span> Dashboard</a>
            </li>
            <li class="nav-item <?php echo ($active_page === 'ProductStore.php') ? 'active' : ''; ?>">
                <a href="ProductStore.php"><span class="nav-icon">📦</span> Product Store</a>
            </li>
            <li class="nav-item <?php echo ($active_page === 'ManageMembers.php') ? 'active' : ''; ?>">
                <a href="ManageMembers.php"><span class="nav-icon">👥</span> Manage Members</a>
            </li>
            <li class="nav-item <?php echo ($active_page === 'ViewLogs.php') ? 'active' : ''; ?>">
                <a href="ViewLogs.php"><span class="nav-icon">📜</span> View Logs</a>
            </li>
            <li class="nav-item <?php echo ($active_page === 'settings.php') ? 'active' : ''; ?>">
                <a href="settings.php"><span class="nav-icon">⚙️</span> Settings</a>
            </li>
        </ul>
    </div>
    
    <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to log out of the system?');"><span class="nav-icon">🚪</span> Logout</a>
</div>