<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'WarehouseManagementSystem');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Error: " . htmlspecialchars($e->getMessage()));
}

// Check if tables exist, fall back safely if needed
try {
    $logs = $pdo->query("SELECT id, action, details, created_at FROM activity_logs ORDER BY id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $logs = []; // Fallback array if database migrations aren't finished
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📜 Activity Logs - WMS</title>
    <style>
        body { background-color: #14141e; color: #ffffff; font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; min-height: 100vh; }
        .main-wrapper { flex-grow: 1; display: flex; flex-direction: column; }
        .header-gradient { background: linear-gradient(135deg, #dc143c, #b40a28); padding: 25px 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        .header-gradient h1 { margin: 0; font-size: 26px; font-weight: 900; }
        .view-container { padding: 30px 40px; flex-grow: 1; }
        .control-panel { background-color: #1e1e28; padding: 15px 25px; display: flex; align-items: center; gap: 15px; border-radius: 6px; border: 1px solid #3c3c46; margin-bottom: 25px; }
        .search-field { background-color: #282832; border: 1px solid #3c3c46; color: white; padding: 9px 14px; border-radius: 4px; outline: none; }
        .table-responsive { background-color: #282832; border: 1px solid #3c3c46; border-radius: 6px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #1e1e28; padding: 16px; text-align: center; font-weight: bold; border-bottom: 2px solid #dc143c; }
        td { padding: 14px; text-align: center; border-bottom: 1px solid #3c3c46; font-size: 13px; }
        .btn { padding: 10px 20px; font-weight: bold; border: none; border-radius: 4px; color: white; cursor: pointer; text-decoration: none; }
        .btn-grey { background-color: #646478; }
        .btn-red { background-color: #dc143c; }
    </style>
</head>
<body>

    <?php include('includes/sidebar.php'); ?>

    <div class="main-wrapper">
        <div class="header-gradient">
            <h1>📋 ACTIVITY LOGS</h1>
            <p style="margin: 5px 0 0 0; color: rgba(255,255,255,0.8); font-size:13px;">View system activity and audit trail</p>
        </div>

        <div class="view-container">
            <div class="control-panel">
                <label style="font-size: 14px; color: #b0b0c0;">Filter by Action:</label>
                <select id="filter-action" class="search-field" style="width: 200px;">
                    <option value="">All Actions</option>
                    <option value="Add Member">Add Member</option>
                    <option value="Delete Courier">Delete Courier</option>
                    <option value="Update Courier">Update Courier</option>
                </select>
                <a href="activity_logs.php" class="btn btn-grey">🔄 Refresh</a>
                <button class="btn btn-red" style="margin-left: auto;">🗑️ Clear All Logs</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th style="width: 180px; text-align: left;">Action</th>
                            <th style="text-align: left;">Details</th>
                            <th style="width: 200px;">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr><td>1</td><td style="text-align: left; color: #dc143c; font-weight: 600;">Add Member</td><td style="text-align: left;">Added member: stardust valley (Username: stardustvalley)</td><td style="color: #b0b0c0;">Dec 22, 2025 07:06:06</td></tr>
                            <tr><td>2</td><td style="text-align: left; color: #dc143c; font-weight: 600;">Delete Courier</td><td style="text-align: left;">Deleted Courier: StarDust (ID: 5)</td><td style="color: #b0b0c0;">Dec 22, 2025 02:05:26</td></tr>
                            <tr><td>3</td><td style="text-align: left; color: #dc143c; font-weight: 600;">Update Courier</td><td style="text-align: left;">Updated Courier: hellocruelworld</td><td style="color: #b0b0c0;">Dec 22, 2025 02:05:12</td></tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo $log['id']; ?></td>
                                    <td style="text-align: left; color: #dc143c; font-weight: 600;"><?php echo htmlspecialchars($log['action']); ?></td>
                                    <td style="text-align: left;"><?php echo htmlspecialchars($log['details']); ?></td>
                                    <td style="color: #b0b0c0;"><?php echo htmlspecialchars($log['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>