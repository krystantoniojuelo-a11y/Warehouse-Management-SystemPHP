<?php
// ==========================================================================
// 1. DATABASE CONFIGURATION & INITIALIZATION
// ==========================================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'WarehouseManagementSystem');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='color:white; background:#dc143c; padding:20px; text-align:center;'>
            <h2>⚠️ Database Connection Error</h2>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
         </div>");
}

$page = isset($_GET['page']) ? trim($_GET['page']) : 'overview';

// ==========================================================================
// 2. DATA PROCESSING FOR INVENTORY SUB-PANEL
// ==========================================================================
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$products = [];

if ($page === 'inventory') {
    $sql = "SELECT p.id, p.item_name, p.price, p.image_path, 
                   IFNULL(r.name, 'N/A') AS receiver_name, 
                   IFNULL(r.address, 'N/A') AS receiver_address 
            FROM products p 
            LEFT JOIN deliveries d ON p.id = d.product_id 
            LEFT JOIN receivers r ON d.receiver_id = r.id";

    if (!empty($search)) {
        $sql .= " WHERE p.item_name LIKE :search OR r.name LIKE :search";
    }

    $stmt = $pdo->prepare($sql);
    if (!empty($search)) {
        $stmt->execute([':search' => "%$search%"]);
    } else {
        $stmt->execute();
    }
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 LBC Warehouse Management System</title>
    <style>
        body {
            background-color: #14141e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background-color: #1e1e28;
            border-right: 1px solid #3c3c46;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .sidebar .brand {
            padding: 25px 20px;
            background: linear-gradient(135deg, #dc143c, #b40a28);
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 1px;
            text-align: center;
            border-bottom: 2px solid #dc143c;
        }
        .sidebar .nav-links {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }
        .sidebar .nav-links li {
            margin: 5px 15px;
        }
        .sidebar .nav-links a {
            display: block;
            color: #b0b0c0;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .sidebar .nav-links a:hover {
            background-color: rgba(220, 20, 60, 0.1);
            color: #ffffff;
        }
        .sidebar .nav-links li.active a {
            background-color: #dc143c;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(220, 20, 60, 0.3);
        }
        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .header-gradient {
            background: linear-gradient(135deg, #dc143c, #b40a28);
            padding: 25px 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .header-gradient h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 900;
        }
        .header-gradient p {
            margin: 5px 0 0 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
        }
        .view-container {
            padding: 30px 40px;
            flex-grow: 1;
        }
        .control-panel {
            background-color: #1e1e28;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 6px;
            border: 1px solid #3c3c46;
            margin-bottom: 25px;
        }
        .btn {
            padding: 10px 20px;
            font-weight: bold;
            font-size: 13px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background 0.2s;
        }
        .btn-green { background-color: #4caf50; }
        .btn-green:hover { background-color: #388e3c; }
        .btn-blue { background-color: #2196f3; }
        .btn-blue:hover { background-color: #1976d2; }
        .btn-red { background-color: #dc143c; }
        .btn-red:hover { background-color: #b40a28; }
        .btn-grey { background-color: #646478; }
        .btn-grey:hover { background-color: #4b4b5a; }
        .search-container { margin-left: auto; }
        .search-form { display: flex; align-items: center; gap: 10px; }
        .search-form label { font-size: 14px; color: #b0b0c0; }
        .search-field {
            background-color: #282832;
            border: 1px solid #3c3c46;
            color: white;
            padding: 9px 14px;
            border-radius: 4px;
            outline: none;
            font-size: 13px;
        }
        .table-responsive {
            background-color: #282832;
            border: 1px solid #3c3c46;
            border-radius: 6px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background-color: #1e1e28;
            padding: 16px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            border-bottom: 2px solid #dc143c;
            color: #ffffff;
        }
        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #3c3c46;
            font-size: 13px;
            vertical-align: middle;
        }
        tr:hover { background-color: rgba(220, 20, 60, 0.08); }
        .product-img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #3c3c46;
        }
        .no-image { color: #707080; font-size: 11px; font-style: italic; }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 10px;
        }
        .card {
            background-color: #282832;
            border: 1px solid #3c3c46;
            border-radius: 6px;
            padding: 25px;
            display: flex;
            flex-direction: column;
        }
        .card h3 {
            margin: 0;
            font-size: 14px;
            color: #b0b0c0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card .value { font-size: 32px; font-weight: bold; margin: 15px 0 0 0; }
        .card.accent-red .value { color: #dc143c; }
        .card.accent-green .value { color: #4caf50; }
        .card.accent-blue .value { color: #2196f3; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">📦 LBC LOGISTICS</div>
        <ul class="nav-links">
            <?php if ($page === 'inventory'): ?>
                <li style="margin: 20px 15px 5px 15px;">
                    <a href="ManagementDashboard.php?page=overview" style="background-color: #646478; color: #ffffff; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                        ⬅️ Back to Dashboard
                    </a>
                </li>
            <?php else: ?>
                <li class="<?php echo ($page === 'overview') ? 'active' : ''; ?>">
                    <a href="ManagementDashboard.php?page=overview">📊 Dashboard Overview</a>
                </li>
                <li class="<?php echo ($page === 'inventory') ? 'active' : ''; ?>">
                    <a href="ManagementDashboard.php?page=inventory">📦 Inventory Stocks</a>
                </li>
                <li class="<?php echo ($page === 'members') ? 'active' : ''; ?>">
                    <a href="ManagementDashboard.php?page=members">👥 Manage Members</a>
                </li>
                <li class="<?php echo ($page === 'logs') ? 'active' : ''; ?>">
                    <a href="ManagementDashboard.php?page=logs">📜 View System Logs</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="main-wrapper">
        
        <div class="header-gradient">
            <?php if ($page === 'inventory'): ?>
                <h1>📦 INVENTORY MANAGEMENT</h1>
                <p>Manage your warehouse products and deliveries</p>
            <?php elseif ($page === 'members'): ?>
                <h1>👥 MEMBER DIRECTION CENTER</h1>
                <p>Administer user profiles and field staff assignments</p>
            <?php elseif ($page === 'logs'): ?>
                <h1>📜 SYSTEM SECURITY LOGS</h1>
                <p>Audit trail logging framework records</p>
            <?php else: ?>
                <h1>📊 MANAGEMENT DASHBOARD</h1>
                <p>Real-time distribution center overview stats</p>
            <?php endif; ?>
        </div>

        <div class="view-container">
            <?php
            switch ($page) {
                case 'inventory':
                    ?>
                    <div class="control-panel">
                        <a href="AddProduct.php" class="btn btn-green">➕ Add Product</a>
                        <a href="ManagementDashboard.php?page=inventory" class="btn btn-grey">🔄 Refresh</a>
                        
                        <div class="search-container">
                            <form method="GET" action="ManagementDashboard.php" class="search-form">
                                <input type="hidden" name="page" value="inventory">
                                <label for="search">Search:</label>
                                <input type="text" id="search" name="search" class="search-field" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-blue">🔍 Search</button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 50px;">ID</th>
                                    <th style="text-align: left; width: 200px;">Product Name</th>
                                    <th style="width: 150px;">Delivery To</th>
                                    <th style="text-align: left; width: 250px;">Address</th>
                                    <th style="width: 100px;">Price</th>
                                    <th style="width: 100px;">Image</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="7" style="color: #707080; padding: 40px; font-style: italic;">No warehouse products found matching the criteria setup.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $row): ?>
                                        <tr>
                                            <td><strong><?php echo $row['id']; ?></strong></td>
                                            <td style="text-align: left; font-weight: 600;"><?php echo htmlspecialchars($row['item_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                                            <td style="text-align: left; color: #b0b0c0;"><?php echo htmlspecialchars($row['receiver_address']); ?></td>
                                            <td style="color: #4caf50; font-weight: bold;">
                                                ₱<?php echo number_format($row['price'], 2); ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($row['image_path'])): ?>
                                                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="product-img" alt="Product">
                                                <?php else: ?>
                                                    <span class="no-image">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="EditProduct.php?id=<?php echo $row['id']; ?>" class="btn btn-blue" style="padding: 6px 12px; font-size: 11px; margin-right: 4px;">✏️ Edit</a>
                                                <button class="btn btn-red" style="padding: 6px 12px; font-size: 11px;" onclick="confirmDelete(<?php echo $row['id']; ?>)">🗑️ Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                    break;

                case 'members':
                    echo "<div class='table-responsive' style='padding: 30px; text-align:center; color:#b0b0c0;'>
                            <h3>👥 Personnel Roster Sub-system Panel</h3>
                            <p>Driver routing tracking structures link module configuration loading.</p>
                          </div>";
                    break;

                case 'logs':
                    echo "<div class='table-responsive' style='padding: 30px; text-align:center; color:#b0b0c0;'>
                            <h3>📜 Operational Event Logging Frame</h3>
                            <p>Real-time database query modifications trace framework array tracking active.</p>
                          </div>";
                    break;

                case 'overview':
                default:
                    $countProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
                    $countDeliveries = $pdo->query("SELECT COUNT(*) FROM deliveries")->fetchColumn();
                    $totalValue = $pdo->query("SELECT IFNULL(SUM(price), 0) FROM products")->fetchColumn();
                    ?>
                    <h2>Welcome Back, Administrative Terminal Manager</h2>
                    <p style="color: #b0b0c0; margin-bottom: 30px;">Here is your general status operational index overview for today:</p>
                    
                    <div class="metrics-grid">
                        <div class="card accent-red">
                            <h3>Total Stock Items</h3>
                            <div class="value"><?php echo $countProducts; ?> units</div>
                        </div>
                        <div class="card accent-blue">
                            <h3>Active Shipments</h3>
                            <div class="value"><?php echo $countDeliveries; ?> orders</div>
                        </div>
                        <div class="card accent-green">
                            <h3>Inventory Net Asset Capitalization</h3>
                            <div class="value">₱<?php echo number_format($totalValue, 2); ?></div>
                        </div>
                    </div>
                    <?php
                    break;
            }
            ?>
        </div>
    </div>

    <script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this product?")) {
            window.location.href = "delete_product.php?id=" + id;
        }
    }
    </script>
</body>
</html>