<?php
// settings.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS - System Settings</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background: #14141e; color: #ffffff; min-height: 100vh; }
        
        /* Master Shared Sidebar Layout Classes */
        .sidebar { width: 250px; background: #1e1e28; border-right: 2px solid #dc143c; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 20px; }
        .brand-container { padding: 30px 20px; background: linear-gradient(90deg, #dc143c, #b40a28); text-align: center; }
        .brand-logo { font-size: 32px; font-weight: 900; color: #ffffff; letter-spacing: 1px; }
        .brand-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.8); margin-top: 5px; }
        .nav-links { list-style: none; margin-top: 20px; }
        .nav-links li a { display: block; padding: 15px 20px; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14px; transition: background 0.3s; }
        .nav-links li:hover a, .nav-links li.active a { background: #32323c; border-left: 4px solid #dc143c; }
        .logout-btn { display: block; margin: 0 20px; padding: 15px; background: #dc143c; color: white; text-align: center; text-decoration: none; font-weight: bold; border-radius: 4px; transition: background 0.3s; }
        .logout-btn:hover { background: #b40a28; }

        /* Main Workspace Controls */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .header-panel { background: linear-gradient(90deg, #dc143c, #b40a28); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; }
        .header-panel h2 { font-size: 28px; font-weight: 900; text-transform: uppercase; }
        .header-panel p { color: rgba(255, 255, 255, 0.8); font-size: 16px; }
        .content-body { padding: 30px 40px; }

        /* Control Panel Containers */
        .dashboard-panel { background: #282832; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .panel-header { font-size: 16px; font-weight: bold; color: #ffffff; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 1px solid #3c3c46; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Input & Actions Styles */
        .select-input { background: #1e1e28; color: #fff; border: 1px solid #3c3c46; font-size: 13px; padding: 10px; border-radius: 4px; outline: none; width: 100%; margin-top: 5px; }
        .checkbox-label { display: flex; align-items: center; gap: 12px; font-size: 14px; color: #c8c8c8; cursor: pointer; margin-top: 10px; }
        .checkbox-label input { width: 16px; height: 16px; accent-color: #dc143c; }
        .action-btn { background: #4caf50; color: #fff; border: none; font-size: 13px; font-weight: bold; padding: 12px 30px; border-radius: 4px; cursor: pointer; text-transform: uppercase; transition: background 0.2s; }
        .action-btn:hover { background: #43a047; }
    </style>
</head>
<body>

    <?php include_once 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-panel">
            <div>
                <h2>⚙️ SYSTEM SETTINGS</h2>
                <p>Configure your warehouse management system options</p>
            </div>
        </div>
        
        <div class="content-body">
            <form method="POST" action="#" style="display: flex; flex-direction: column;">
                
                <div class="dashboard-panel">
                    <div class="panel-header">🔒 Security & Session</div>
                    <div style="max-width: 400px;">
                        <label style="font-size:13px; color:#b0b0c0;">Auto-Logout Time:</label>
                        <select class="select-input">
                            <option value="disabled">Auto-Logout Disabled</option>
                            <option value="15">15 Minutes</option>
                            <option value="30">30 Minutes</option>
                        </select>
                        <p style="color:#4caf50; font-size:12px; margin-top:8px;">✓ Auto-Logout Disabled</p>
                    </div>
                </div>

                <div class="dashboard-panel">
                    <div class="panel-header">🎨 Appearance</div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-size:13px; color:#b0b0c0;">Theme:</label>
                            <select class="select-input">
                                <option value="dark">Dark Theme (Default)</option>
                                <option value="light">Light Theme</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:13px; color:#b0b0c0;">Language:</label>
                            <select class="select-input">
                                <option value="en">English (US)</option>
                                <option value="tl">Filipino</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="dashboard-panel">
                    <div class="panel-header">🔔 Notifications & Preferences</div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label class="checkbox-label">
                            <input type="checkbox" checked> Enable Desktop Notifications
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" checked> Enable Sound Alerts
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox"> Auto-Refresh Dashboard (Every 30 seconds)
                        </label>
                    </div>
                </div>

                <button type="submit" class="action-btn" style="align-self: flex-end;">💾 Save Configurations</button>
            </form>
        </div>
    </div>

</body>
</html>