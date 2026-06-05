<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'WarehouseManagementSystem');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Check if we are updating an existing product or adding a new one
$productId = isset($_GET['id']) ? intval($_GET['id']) : -1;
$title = ($productId === -1) ? "Add New Product" : "Edit Product";

$productData = [
    'item_name' => '',
    'price' => '',
    'image_path' => '',
    'receiver_id' => '',
    'status' => 'Pending'
];

// Fetch current info if editing
if ($productId !== -1) {
    $stmt = $pdo->prepare("SELECT p.item_name, p.price, p.image_path, d.receiver_id, d.status 
                           FROM products p 
                           LEFT JOIN deliveries d ON p.id = d.product_id 
                           WHERE p.id = :id");
    $stmt->execute([':id' => $productId]);
    $fetched = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched) {
        $productData = array_merge($productData, $fetched);
    }
}

// Fetch available receivers for dropdown
$receiversStmt = $pdo->query("SELECT id, name, address FROM receivers ORDER BY name");
$receivers = $receiversStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📦 <?php echo $title; ?></title>
    <style>
        body {
            background-color: #14141e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }
        .form-card {
            background-color: #282832;
            width: 100%;
            max-width: 600px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        .header {
            background-color: #dc143c;
            padding: 20px 30px;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .form-body {
            padding: 30px 40px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            box-sizing: border-box;
            background-color: #14141e;
            color: #ffffff;
            font-size: 14px;
            padding: 10px 12px;
            border: 2px solid #3c3c46;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #2196f3;
        }
        select.form-control option {
            background-color: #14141e;
            color: #ffffff;
        }
        .button-panel {
            background-color: #14141e;
            padding: 20px 0;
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .btn {
            padding: 12px 30px;
            font-weight: bold;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-save { background-color: #4caf50; }
        .btn-save:hover { background-color: #388e3c; }
        .btn-cancel { background-color: #969696; }
        .btn-cancel:hover { background-color: #787878; }
    </style>
</head>
<body>

    <div class="form-card">
        <div class="header">
            <h2><?php echo $title; ?></h2>
        </div>
        
        <form action="save_product.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
            
            <div class="form-body">
                <div class="form-group">
                    <label for="item_name">Product Name:</label>
                    <input type="text" id="item_name" name="item_name" class="form-control" value="<?php echo htmlspecialchars($productData['item_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (₱):</label>
                    <input type="number" step="0.01" id="price" name="price" class="form-control" value="<?php echo htmlspecialchars($productData['price']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="image_path">Image URL:</label>
                    <input type="text" id="image_path" name="image_path" class="form-control" value="<?php echo htmlspecialchars($productData['image_path']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="receiver_id">Delivery To:</label>
                    <select id="receiver_id" name="receiver_id" class="form-control">
                        <option value="">-- Select Receiver --</option>
                        <?php foreach ($receivers as $r): ?>
                            <option value="<?php echo $r['id']; ?>" <?php echo ($productData['receiver_id'] == $r['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($r['name'] . " - " . $r['address']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status">Delivery Status:</label>
                    <select id="status" name="status" class="form-control">
                        <?php 
                        $statuses = ["Pending", "In Transit", "Delivered", "Canceled"];
                        foreach ($statuses as $st) {
                            $selected = ($productData['status'] === $st) ? 'selected' : '';
                            echo "<option value='$st' $selected>$st</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="button-panel">
                <button type="submit" class="btn btn-save">💾 Save</button>
                <button type="button" class="btn btn-cancel" onclick="window.location.href='ProductManagement.php'">✕ Cancel</button>
            </div>
        </form>
    </div>

</body>
</html>