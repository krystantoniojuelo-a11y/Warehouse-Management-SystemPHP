<?php
// ManagementDashboard.php
session_start();

// Security Guard Checkpoint: Redirect unauthenticated traffic back to login wall
if (!isset($_SESSION['wms_user'])) {
    header("Location: ManagerLogin.php");
    exit();
}

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$error_msg = "";

// Initialize counts to 0
$total_packages = 0;
$delivered_packages = 0;
$pending_packages = 0;
$canceled_packages = 0;
$active_couriers = 0;

try {
    // 1. Count Total Packages
    $stmt = $db->query("SELECT COUNT(*) FROM deliveries");
    $total_packages = $stmt->fetchColumn();

    // 2. Count Delivered Packages (Using your exact column: delivery_status)
    $stmt = $db->prepare("SELECT COUNT(*) FROM deliveries WHERE delivery_status = ?");
    $stmt->execute(['Delivered']);
    $delivered_packages = $stmt->fetchColumn();

    // 3. Count Pending Packages 
    $stmt = $db->prepare("SELECT COUNT(*) FROM deliveries WHERE delivery_status = ? OR delivery_status = ?");
    $stmt->execute(['Pending', 'In Transit']);
    $pending_packages = $stmt->fetchColumn();

    // 4. Count Canceled Packages
    $stmt = $db->prepare("SELECT COUNT(*) FROM deliveries WHERE delivery_status = ?");
    $stmt->execute(['Canceled']);
    $canceled_packages = $stmt->fetchColumn();

    // 5. Count Registered Staff/Couriers from your members table
    $stmt = $db->prepare("SELECT COUNT(*) FROM members WHERE role = ?");
    $stmt->execute(['courier']);
    $active_couriers = $stmt->fetchColumn();

} catch (PDOException $e) {
    $error_msg = "Database Connection Error Profile Checked: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS - Warehouse Operation Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background: #14141e; color: #ffffff; min-height: 100vh; }
        
        /* Sidebar Template System Integration */
        .sidebar { width: 250px; background: #1e1e28; border-right: 2px solid #dc143c; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 20px; }
        .brand-container { padding: 30px 20px; background: linear-gradient(90deg, #dc143c, #b40a28); text-align: center; }
        .brand-logo { font-size: 32px; font-weight: 900; color: #ffffff; letter-spacing: 1px; }
        .brand-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.8); margin-top: 5px; }
        .nav-menu { list-style: none; margin-top: 20px; }
        .nav-item a { display: block; padding: 15px 20px; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14px; transition: background 0.3s; }
        .nav-item a:hover, .nav-item.active a { background: #32323c; border-left: 4px solid #dc143c; padding-left: 16px; }
        .logout-btn { display: block; margin: 0 20px; padding: 15px; background: #dc143c; color: white; text-align: center; text-decoration: none; font-weight: bold; border-radius: 4px; transition: background 0.3s; }
        .logout-btn:hover { background: #b40a28; }

        /* Workspace Core Frames */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .header-panel { background: linear-gradient(90deg, #dc143c, #b40a28); padding: 25px 40px; }
        .header-panel h2 { font-size: 28px; font-weight: 900; letter-spacing: 0.5px; }
        .header-panel p { color: rgba(255, 255, 255, 0.85); font-size: 15px; margin-top: 4px; }
        
        .content-body { padding: 40px; }
        .alert-error { padding: 15px; background: rgba(233, 30, 99, 0.1); border: 1px solid #e91e63; color: #e91e63; border-radius: 6px; margin-bottom: 25px; font-weight: 600; font-size: 14px; }

        /* Dashboard Overview Grid Components */
        .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #282832; border-radius: 8px; padding: 25px 20px; position: relative; border-bottom: 4px solid #3c3c46; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        
        /* Thematic Card Highlights */
        .card-total { border-bottom-color: #ffc107; }
        .card-delivered { border-bottom-color: #4caf50; }
        .card-pending { border-bottom-color: #03a9f4; }
        .card-canceled { border-bottom-color: #e91e63; }
        .card-couriers { border-bottom-color: #9c27b0; }

        .stat-card h3 { font-size: 12px; color: #8a8d93; text-transform: uppercase; letter-spacing: 0.5px; font-weight: bold; }
        .stat-number { font-size: 36px; font-weight: 800; color: #ffffff; margin-top: 10px; }
        .stat-icon { position: absolute; right: 20px; bottom: 20px; font-size: 28px; opacity: 0.25; }
    </style>
</head>
<body>

    <?php 
    if(file_exists('includes/sidebar.php')) {
        include_once 'includes/sidebar.php'; 
    } else {
        echo '<div class="sidebar"><div class="brand-container"><div class="brand-logo">WMS</div><div class="brand-subtitle">Management Desk</div></div><ul class="nav-menu"><li class="nav-item active"><a href="ManagementDashboard.php">📊 Dashboard</a></li><li class="nav-item"><a href="ProductStore.php">📦 Product Store</a></li><li class="nav-item"><a href="ManageMembers.php">👥 Manage Members</a></li><li class="nav-item"><a href="ViewLogs.php">📜 View Logs</a></li></ul><a href="logout.php" class="logout-btn">Logout</a></div>';
    }
    ?>

    <div class="main-content">
        <div class="header-panel">
            <h2>📊 WAREHOUSE DASHBOARD</h2>
            <p>Real-time terminal oversight metrics, operational summaries, and field courier tracking states</p>
        </div>
        
        <div class="content-body">
            <?php if(!empty($error_msg)): ?>
                <div class="alert-error">⚠️ <?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card card-total">
                    <h3>Total Packages</h3>
                    <div class="stat-number"><?php echo $total_packages; ?></div>
                    <div class="stat-icon">📦</div>
                </div>
                
                <div class="stat-card card-delivered">
                    <h3>Delivered</h3>
                    <div class="stat-number"><?php echo $delivered_packages; ?></div>
                    <div class="stat-icon">✓</div>
                </div>

                <div class="stat-card card-pending">
                    <h3>Pending &amp; Transit</h3>
                    <div class="stat-number"><?php echo $pending_packages; ?></div>
                    <div class="stat-icon">⏱</div>
                </div>

                <div class="stat-card card-canceled">
                    <h3>Canceled</h3>
                    <div class="stat-number"><?php echo $canceled_packages; ?></div>
                    <div class="stat-icon">✕</div>
                </div>

                <div class="stat-card card-couriers">
                    <h3>Active Couriers</h3>
                    <div class="stat-number"><?php echo $active_couriers; ?></div>
                    <div class="stat-icon">👤</div>
                </div>
            </div>

            <div style="background: #282832; border-radius: 8px; padding: 30px; text-align: center; color: #8a8d93; font-style: italic; border: 1px dashed #3c3c46;">
                Select operations items from the navigation panel to manage live data metrics.
            </div>
        </div>
    </div>

</body>
</html>