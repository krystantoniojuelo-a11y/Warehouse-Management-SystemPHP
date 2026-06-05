<?php
// ViewLogs.php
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
$logs = [];

try {
    // Read the system ledger activities, newest entries first
    $query = "SELECT id, action_type, details, created_at FROM activity_logs ORDER BY id DESC";
    $stmt = $db->query($query);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Log Engine Error Verification Check: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS - System Activity Logs Ledger</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background: #14141e; color: #ffffff; min-height: 100vh; }
        
        /* Sidebar Navigation Layout Wrapper Component */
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

        /* Data Matrix Ledger Container styles */
        .wms-table-container { background: #282832; border-radius: 12px; border-top: 4px solid #dc143c; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .wms-data-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .wms-data-table th { background: #1e1e28; color: #8a8d93; text-transform: uppercase; font-size: 11px; font-weight: bold; letter-spacing: 0.5px; padding: 16px 20px; border-bottom: 2px solid #3c3c46; }
        .wms-data-table td { padding: 16px 20px; color: #e1e1e6; border-bottom: 1px solid #3c3c46; vertical-align: middle; line-height: 1.5; }
        
        /* Inline Status Micro-badges */
        .type-badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; font-family: monospace; background: #32323c; color: #ffc107; border: 1px solid #4e4e5a; }
    </style>
</head>
<body>

    <?php 
    if(file_exists('includes/sidebar.php')) {
        include_once 'includes/sidebar.php'; 
    } else {
        // Safe internal fallback component configuration 
        echo '<div class="sidebar"><div class="brand-container"><div class="brand-logo">WMS</div><div class="brand-subtitle">Management Desk</div></div><ul class="nav-menu"><li class="nav-item"><a href="ProductStore.php">📦 Product Store</a></li><li class="nav-item"><a href="ManageMembers.php">👥 Manage Members</a></li><li class="nav-item active"><a href="ViewLogs.php">📜 View Logs</a></li></ul><a href="logout.php" class="logout-btn">Logout</a></div>';
    }
    ?>

    <div class="main-content">
        <div class="header-panel">
            <h2>📋 SYSTEM AUDIT LOGS</h2>
            <p>Review absolute tracking logs and data modifications executed in real-time</p>
        </div>
        
        <div class="content-body">
            <?php if(!empty($error_msg)): ?>
                <div class="alert-error"><strong>Core Log Registry Fault:</strong> <?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>

            <div class="wms-table-container">
                <table class="wms-data-table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">Log ID</th>
                            <th style="width: 25%;">Action Type</th>
                            <th style="width: 45%;">Modification Particular Details Description</th>
                            <th style="width: 20%;">Execution Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($logs)): foreach($logs as $log): ?>
                            <tr>
                                <td style="font-weight: bold; color: #8a8d93;">#<?php echo $log['id']; ?></td>
                                Tz<td><span class="type-badge"><?php echo htmlspecialchars($log['action_type']); ?></span></td>
                                <td style="color: #ffffff; font-weight: 500;"><?php echo htmlspecialchars($log['details']); ?></td>
                                <td style="font-size: 13px; color: #8a8d93; font-family: monospace;"><?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: #8a8d93; font-style: italic; padding: 40px;">
                                    No administrative system action modifications recorded inside live ledger yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>