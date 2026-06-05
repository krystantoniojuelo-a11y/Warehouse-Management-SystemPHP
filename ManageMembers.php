<?php
// ManageMembers.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$message = "";
$message_type = "";

// Handle Form Processing: Add New Staff Member/Courier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
    if ($_POST['action_type'] === 'add_member') {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $role = 'courier'; // Default designation matching schema assignments

        if (!empty($name) && !empty($username) && !empty($password)) {
            try {
                // Check if username already exists
                $check = $db->prepare("SELECT COUNT(*) FROM members WHERE username = ?");
                $check->execute([$username]);
                
                if ($check->fetchColumn() > 0) {
                    $message = "Username already taken inside logistics system directory.";
                    $message_type = "error";
                } else {
                    // Plaintext password used to match standard legacy educational assignments directly
                    $stmt = $db->prepare("INSERT INTO members (name, username, password, role) VALUES (?, ?, ?, ?)");
                    if ($stmt->execute([$name, $username, $password, $role])) {
                        // System logging entry track record
                        $log = $db->prepare("INSERT INTO activity_logs (action, details, timestamp) VALUES ('Add Member', ?, NOW())");
                        $log->execute(["Registered new courier account: " . $name . " (User: " . $username . ")"]);
                        
                        $message = "New courier staff profile successfully deployed.";
                        $message_type = "success";
                    }
                }
            } catch (PDOException $e) {
                $message = "Database execution breakdown: " . $e->getMessage();
                $message_type = "error";
            }
        }
    }
}

// Read current membership directory layout records securely
try {
    $stmt = $db->query("SELECT id, name, username, role FROM members ORDER BY id DESC");
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $members = [];
    $message = "Unable to fetch roster profiles: " . $e->getMessage();
    $message_type = "error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS - Manage Members</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background: #14141e; color: #ffffff; min-height: 100vh; }
        
        /* Sidebar layout link integration */
        .sidebar { width: 250px; background: #1e1e28; border-right: 2px solid #dc143c; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 20px; }
        .brand-container { padding: 30px 20px; background: linear-gradient(90deg, #dc143c, #b40a28); text-align: center; }
        .brand-logo { font-size: 32px; font-weight: 900; color: #ffffff; letter-spacing: 1px; }
        .brand-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.8); margin-top: 5px; }
        .nav-menu { list-style: none; margin-top: 20px; }
        .nav-item a { display: block; padding: 15px 20px; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14px; transition: background 0.3s; }
        .nav-item a:hover, .nav-item.active a { background: #32323c; }
        .nav-icon { margin-right: 10px; }
        .logout-btn { display: block; margin: 0 20px; padding: 15px; background: #dc143c; color: white; text-align: center; text-decoration: none; font-weight: bold; border-radius: 4px; transition: background 0.3s; }
        .logout-btn:hover { background: #b40a28; }

        /* Workspace Wrapper Viewports */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .header-panel { background: linear-gradient(90deg, #dc143c, #b40a28); padding: 25px 40px; }
        .header-panel h2 { font-size: 28px; font-weight: 900; }
        .header-panel p { color: rgba(255, 255, 255, 0.85); font-size: 15px; margin-top: 4px; }
        .content-body { padding: 40px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; }

        /* Card panels */
        .action-panel { background: #282832; border-radius: 8px; padding: 25px; height: fit-content; border-top: 4px solid #dc143c; }
        .panel-title { font-size: 18px; font-weight: bold; color: #ffffff; margin-bottom: 20px; border-bottom: 1px solid #3c3c46; padding-bottom: 10px; }
        
        /* Modernized Form Control Structures */
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-size: 12px; color: #8a8d93; text-transform: uppercase; margin-bottom: 6px; font-weight: 600; }
        .form-input { width: 100%; background: #1e1e28; border: 1px solid #3c3c46; color: #fff; padding: 10px 14px; border-radius: 4px; font-size: 14px; outline: none; transition: border 0.2s; }
        .form-input:focus { border-color: #dc143c; }
        .submit-btn { width: 100%; background: #dc143c; color: #fff; border: none; padding: 12px; font-weight: bold; font-size: 14px; border-radius: 4px; cursor: pointer; text-transform: uppercase; transition: background 0.2s; margin-top: 10px; }
        .submit-btn:hover { background: #b40a28; }

        /* Clean Matrix Grid Tables */
        .wms-table { width: 100%; border-collapse: collapse; text-align: left; background: #282832; border-radius: 8px; overflow: hidden; }
        .wms-table th { padding: 14px; background: #1e1e28; color: #8a8d93; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #3c3c46; }
        .wms-table td { padding: 14px; color: #ffffff; border-bottom: 1px solid #3c3c46; font-size: 14px; }
        .wms-table tr:hover { background: #32323c; }
        
        .role-badge { font-size: 11px; padding: 4px 8px; border-radius: 4px; font-weight: bold; text-transform: uppercase; background: rgba(33, 150, 243, 0.15); color: #2196f3; }
        .alert-box { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; font-weight: 600; grid-column: 1 / -1; }
        .alert-success { background: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; color: #4caf50; }
        .alert-error { background: rgba(233, 30, 99, 0.1); border: 1px solid #e91e63; color: #e91e63; }
    </style>
</head>
<body>

    <?php include_once 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-panel">
            <h2>👤 STAFF MANAGEMENT ROSTER</h2>
            <p>Deploy courier accounts and oversee staff profile access metrics</p>
        </div>
        
        <div class="content-body">
            <?php if(!empty($message)): ?>
                <div class="alert-box alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="action-panel">
                <div class="panel-title">Add New Courier Account</div>
                <form method="POST">
                    <input type="hidden" name="action_type" value="add_member">
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-input" placeholder="e.g. Juan Dela Cruz" required autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">System Username</label>
                        <input type="text" name="username" class="form-input" placeholder="Unique system identifier" required autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Account Password</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="submit-btn">Register Account</button>
                </form>
            </div>

            <div class="action-panel" style="padding: 0; overflow: hidden;">
                <div style="padding: 25px 25px 5px 25px;"><div class="panel-title" style="border: none; margin-bottom: 0;">Active Logistics Roster</div></div>
                <table class="wms-table">
                    <thead>
                        <tr>
                            <th>Account ID</th>
                            <th>Staff Name</th>
                            <th>System Username</th>
                            <th>Security Access Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($members)): foreach($members as $user): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                            <td><code><?php echo htmlspecialchars($user['username']); ?></code></td>
                            <td><span class="role-badge"><?php echo htmlspecialchars($user['role'] ?: 'courier'); ?></span></td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="4" style="color: #8a8d93; text-align: center; font-style: italic; padding: 25px;">No courier accounts recorded in system yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>