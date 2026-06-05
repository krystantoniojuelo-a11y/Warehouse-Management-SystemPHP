<?php
// ManagerLogin.php
session_start();
require_once 'config/database.php';

// If an active session is already recognized, bypass directly to the store
if (isset($_SESSION['wms_user'])) {
    header("Location: ProductStore.php");
    exit();
}

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        try {
            // Locate the user account from your clean 'members' table
            $stmt = $db->prepare("SELECT id, username, password, name, role FROM members WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Validate the plain-text credential token match
            if ($user && $password === $user['password']) {
                // Initialize global session states
                $_SESSION['wms_user'] = $user['username'];
                $_SESSION['wms_user_id'] = $user['id'];
                $_SESSION['wms_user_name'] = $user['name'];
                $_SESSION['wms_user_role'] = $user['role'];
                
                // Redirect straight to your live product store dashboard panel
                header("Location: ProductStore.php");
                exit();
            } else {
                $error_msg = "Access Denied: Invalid username or security password combo.";
            }
        } catch (PDOException $e) {
            $error_msg = "Authentication Engine Fault: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all identity verification input variables.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS - Core Authentication Checkpoint</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #14141e; color: #ffffff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        /* Matching Dark-Crimson Core Box Frame */
        .login-card { background: #282832; border-radius: 12px; border-top: 6px solid #dc143c; width: 420px; padding: 40px 35px; box-shadow: 0 20px 40px rgba(0,0,0,0.6); }
        
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { font-size: 28px; font-weight: 900; letter-spacing: 1px; color: #ffffff; }
        .login-header p { color: #8a8d93; font-size: 12px; margin-top: 6px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
        
        /* Input Field Element Formations */
        .input-group { margin-bottom: 22px; display: flex; flex-direction: column; gap: 8px; }
        .input-group label { font-size: 11px; color: #8a8d93; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .login-input { background: #1e1e28; color: #fff; border: 1px solid #3c3c46; padding: 14px 16px; border-radius: 4px; width: 100%; font-size: 14px; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .login-input:focus { border-color: #dc143c; box-shadow: 0 0 8px rgba(220, 20, 60, 0.2); }
        
        /* Error Alert Banner */
        .alert-error { padding: 12px 15px; background: rgba(233, 30, 99, 0.1); border: 1px solid #e91e63; color: #e91e63; border-radius: 4px; margin-bottom: 25px; font-size: 13px; font-weight: 600; text-align: center; line-height: 1.4; }
        
        /* Interactive Submit Action Mechanism */
        .login-btn { background: linear-gradient(90deg, #dc143c, #b40a28); color: white; border: none; padding: 15px; font-weight: bold; border-radius: 4px; cursor: pointer; text-transform: uppercase; font-size: 14px; width: 100%; letter-spacing: 0.5px; margin-top: 10px; transition: opacity 0.2s, transform 0.1s; }
        .login-btn:hover { opacity: 0.95; }
        .login-btn:active { transform: scale(0.99); }
        
        .system-footer { margin-top: 30px; text-align: center; font-size: 11px; color: #4e4e5a; text-transform: uppercase; letter-spacing: 0.5px; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h2>🏪 WMS SYSTEM</h2>
            <p>Identity Verification Desk</p>
        </div>
        
        <?php if(!empty($error_msg)): ?>
            <div class="alert-error">⚠️ <?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="ManagerLogin.php">
            <div class="input-group">
                <label>Operational Username ID</label>
                <input type="text" name="username" class="login-input" placeholder="Enter username credential token" required autofocus>
            </div>
            
            <div class="input-group">
                <label>Security Access Password</label>
                <input type="password" name="password" class="login-input" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="login-btn">🔐 Authenticate Terminal</button>
        </form>
        
        <div class="system-footer">
            PHP Framework Core Environment Connection Live
        </div>
    </div>

</body>
</html>