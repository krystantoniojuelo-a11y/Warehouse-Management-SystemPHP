<?php
// ProductStore.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$message = "";
$message_type = "";

// Handle CRUD Modifications (Insert / Update / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'save_product') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $item_name = trim($_POST['item_name']);
        $price = floatval($_POST['price']);
        $image_path = trim($_POST['image_path']);
        
        try {
            if ($id > 0) {
                // Update product profile info
                $stmt = $db->prepare("UPDATE products SET item_name = ?, price = ?, image_path = ? WHERE id = ?");
                $stmt->execute([$item_name, $price, $image_path, $id]);
                $message = "Product datasets updated successfully.";
            } else {
                // Insert brand new product profile record
                $stmt = $db->prepare("INSERT INTO products (item_name, price, image_path) VALUES (?, ?, ?)");
                $stmt->execute([$item_name, $price, $image_path]);
                $message = "New product profile added to store stocks.";
            }
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Database Processing Error: " . $e->getMessage();
            $message_type = "error";
        }
    } elseif ($_POST['action'] === 'delete_product') {
        $id = intval($_POST['id']);
        try {
            $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Product completely purged from database records.";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Database Purge Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Securely pull item payload matching your exact left join query structures
try {
    $query = "SELECT p.id, p.item_name, p.price, p.image_path, 
                     IFNULL(r.name,'N/A') AS receiver_name, 
                     IFNULL(r.address,'N/A') AS receiver_address 
              FROM products p 
              LEFT JOIN deliveries d ON p.id = d.product_id 
              LEFT JOIN receivers r ON d.receiver_id = r.id
              ORDER BY p.id DESC";
              
    $stmt = $db->query($query);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
    $error_msg = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WMS - Product Store</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background: #14141e; color: #ffffff; min-height: 100vh; }
        
        /* Sidebar Template Wrapper Linkage */
        .sidebar { width: 250px; background: #1e1e28; border-right: 2px solid #dc143c; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 20px; }
        .brand-container { padding: 30px 20px; background: linear-gradient(90deg, #dc143c, #b40a28); text-align: center; }
        .brand-logo { font-size: 32px; font-weight: 900; color: #ffffff; letter-spacing: 1px; }
        .brand-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.8); margin-top: 5px; }
        .nav-menu { list-style: none; margin-top: 20px; }
        .nav-item a { display: block; padding: 15px 20px; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 14px; transition: background 0.3s; }
        .nav-item a:hover, .nav-item.active a { background: #32323c; }
        .logout-btn { display: block; margin: 0 20px; padding: 15px; background: #dc143c; color: white; text-align: center; text-decoration: none; font-weight: bold; border-radius: 4px; transition: background 0.3s; }
        .logout-btn:hover { background: #b40a28; }

        /* Main Workspace Container Layout */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .header-panel { background: linear-gradient(90deg, #dc143c, #b40a28); padding: 25px 40px; display: flex; align-items: center; justify-content: space-between; }
        .header-panel h2 { font-size: 28px; font-weight: 900; letter-spacing: 0.5px; }
        .header-panel p { color: rgba(255, 255, 255, 0.85); font-size: 15px; margin-top: 4px; }
        
        .content-body { padding: 40px; }
        .alert-error { padding: 15px; background: rgba(233, 30, 99, 0.1); border: 1px solid #e91e63; color: #e91e63; border-radius: 6px; margin-bottom: 25px; font-weight: 600; }
        .alert-success { padding: 15px; background: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; color: #4caf50; border-radius: 6px; margin-bottom: 25px; font-weight: 600; }

        /* Dynamic Product Card Grid System */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 30px; }
        
        /* Modernized Item Card Element */
        .product-card { background: #282832; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; border-top: 4px solid #dc143c; transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.3s ease; cursor: pointer; position: relative; overflow: hidden; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4); }
        
        /* Card Image Holder Box */
        .image-frame { width: 100%; height: 160px; background: #1e1e28; border: 1px solid #3c3c46; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 15px; }
        .image-frame img { width: 100%; height: 100%; object-fit: cover; }
        .image-placeholder { font-size: 48px; filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.3)); }

        /* Text Data Layouts Inside Cards */
        .item-title { font-size: 17px; font-weight: bold; color: #ffffff; text-align: center; margin-bottom: 12px; line-height: 1.3; height: 44px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .meta-group { background: #1e1e28; padding: 10px; border-radius: 6px; margin-bottom: 15px; border-left: 3px solid #3c3c46; }
        .meta-label { font-size: 11px; color: #8a8d93; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px; }
        .meta-val-recipient { font-size: 13px; font-weight: 700; color: #4caf50; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .meta-val-address { font-size: 12px; color: #c8c8c8; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 32px; line-height: 1.3; }
        
        .item-price { font-size: 22px; font-weight: 800; color: #ffc107; text-align: center; margin-top: auto; padding-top: 10px; border-top: 1px dashed #3c3c46; }

        /* Control Panel Buttons */
        .add-product-btn { background: #ffffff; color: #14141e; border: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; font-size: 13px; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: background 0.2s; }
        .add-product-btn:hover { background: #ffc107; color: #14141e; }

        /* Styled Modal Window Component Layouts */
        .wms-modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(10, 10, 15, 0.85); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.25s ease; }
        .wms-modal-overlay.active { opacity: 1; pointer-events: auto; }
        .wms-modal-card { background: #282832; border-radius: 12px; border-top: 6px solid #dc143c; width: 460px; padding: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); transform: scale(0.9); transition: transform 0.25s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .wms-modal-overlay.active .wms-modal-card { transform: scale(1); }
        
        .modal-header { font-size: 20px; font-weight: bold; color: #ffffff; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #3c3c46; display: flex; justify-content: space-between; align-items: center; }
        .modal-row { margin-bottom: 15px; }
        
        .modal-input { background: #1e1e28; color: #fff; border: 1px solid #3c3c46; padding: 10px 14px; border-radius: 4px; width: 100%; font-size: 14px; margin-top: 5px; outline: none; }
        .modal-input:focus { border-color: #dc143c; }
        
        .btn-panel-row { display: flex; gap: 10px; margin-top: 25px; }
        .modal-save-btn { flex: 2; background: #4caf50; color: white; border: none; padding: 12px; font-weight: bold; border-radius: 4px; cursor: pointer; text-transform: uppercase; font-size: 13px; }
        .modal-save-btn:hover { background: #43a047; }
        .modal-del-btn { flex: 1; background: rgba(233, 30, 99, 0.15); border: 1px solid #e91e63; color: #e91e63; border-radius: 4px; cursor: pointer; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .modal-del-btn:hover { background: #e91e63; color: white; }
    </style>
</head>
<body>

    <?php include_once 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header-panel">
            <div>
                <h2>🏪 PRODUCT STORE</h2>
                <p>Browse active inventory and delivery configurations within the logistics framework</p>
            </div>
            <button class="add-product-btn" onclick="openAddModal()">➕ Add Product</button>
        </div>
        
        <div class="content-body">
            <?php if(!empty($message)): ?>
                <div class="alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if(isset($error_msg)): ?>
                <div class="alert-error"><strong>Inventory Core Error Execution Profile Check:</strong> <?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>

            <div class="products-grid">
                <?php if(!empty($products)): foreach($products as $item): ?>
                    <div class="product-card" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                        <div class="image-frame">
                            <?php if(!empty($item['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="Product Rendering Asset">
                            <?php else: ?>
                                <span class="image-placeholder">📦</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-title"><?php echo htmlspecialchars($item['item_name']); ?></div>
                        
                        <div class="meta-group">
                            <span class="meta-label">Product Delivery To:</span>
                            <div class="meta-val-recipient"><?php echo htmlspecialchars($item['receiver_name']); ?></div>
                        </div>

                        <div class="meta-group">
                            <span class="meta-label">Address of Delivery:</span>
                            <div class="meta-val-address"><?php echo htmlspecialchars($item['receiver_address']); ?></div>
                        </div>

                        <div class="item-price">₱<?php echo number_format($item['price'], 2); ?></div>
                    </div>
                <?php endforeach; else: ?>
                    <div style="grid-column: 1/-1; color: #8a8d93; text-align: center; font-style: italic; padding: 40px; background: #282832; border-radius: 8px;">
                        No product assets currently indexed inside the local storage database records.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="wms-modal-overlay" id="managerModal" onclick="closeModalOverlay(event)">
        <div class="wms-modal-card" onclick="event.stopPropagation()">
            <div class="modal-header">
                <span id="m_title_banner">Product Desk</span>
                <span style="cursor: pointer; opacity: 0.7;" onclick="hideModal()">✕</span>
            </div>
            
            <form method="POST" id="modal-crud-form">
                <input type="hidden" name="action" id="form-action" value="save_product">
                <input type="hidden" name="id" id="m_id_val" value="0">
                
                <div class="modal-body">
                    <div class="modal-row" id="id-display-container">
                        <span class="meta-label">Product DB Reference Code</span>
                        <div id="m_id_display" style="font-weight: bold; color: #ffc107; margin-top: 4px;"></div>
                    </div>
                    
                    <div class="modal-row">
                        <span class="meta-label">Item Designation Label</span>
                        <input type="text" name="item_name" id="m_name_input" class="modal-input" placeholder="e.g. Premium Footwear Pack" required>
                    </div>

                    <div class="modal-row">
                        <span class="meta-label">Financial Value Target Cost (₱)</span>
                        <input type="number" step="0.01" name="price" id="m_price_input" class="modal-input" placeholder="0.00" required>
                    </div>

                    <div class="modal-row">
                        <span class="meta-label">Product Image Relative System Path / Asset Link</span>
                        <input type="text" name="image_path" id="m_img_input" class="modal-input" placeholder="e.g. assets/item.png">
                    </div>
                    
                    <div id="delivery-info-box" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px; background: #1e1e28; padding: 12px; border-radius: 6px;">
                        <div>
                            <span class="meta-label">Consignee Route Target</span>
                            <div id="m_receiver_display" style="color: #4caf50; font-weight: bold; font-size: 13px; margin-top: 4px;"></div>
                        </div>
                        <div>
                            <span class="meta-label">Destination Mapping</span>
                            <div id="m_address_display" style="color: #c8c8c8; font-size: 12px; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"></div>
                        </div>
                    </div>
                    
                    <div class="btn-panel-row">
                        <button type="button" class="modal-del-btn" id="modal-delete-action-btn" onclick="triggerDeleteAsset()">✕ Remove</button>
                        <button type="submit" class="modal-save-btn" id="modal-submit-action-btn">💾 Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const overlay = document.getElementById('managerModal');
        const crudForm = document.getElementById('modal-crud-form');
        const actionField = document.getElementById('form-action');
        
        function openAddModal() {
            crudForm.reset();
            actionField.value = "save_product";
            document.getElementById('m_id_val').value = "0";
            document.getElementById('m_title_banner').innerText = "➕ Create New Product Profile";
            
            // Hide specific read-only delivery/ID parameters for basic instantiation forms
            document.getElementById('id-display-container').style.display = 'none';
            document.getElementById('delivery-info-box').style.display = 'none';
            document.getElementById('modal-delete-action-btn').style.display = 'none';
            document.getElementById('modal-submit-action-btn').innerText = "💾 Deploy Asset";
            
            overlay.classList.add('active');
        }

        function openEditModal(item) {
            actionField.value = "save_product";
            document.getElementById('m_title_banner').innerText = "✏️ Manage Asset - " + item.item_name;
            document.getElementById('m_id_val').value = item.id;
            document.getElementById('m_id_display').innerText = "#" + item.id;
            
            // Map form variables cleanly
            document.getElementById('m_name_input').value = item.item_name;
            document.getElementById('m_price_input').value = parseFloat(item.price);
            document.getElementById('m_img_input').value = item.image_path;
            
            // Bring read-only metrics back online for joined variables
            document.getElementById('m_receiver_display').innerText = item.receiver_name;
            document.getElementById('m_address_display').innerText = item.receiver_address;
            
            document.getElementById('id-display-container').style.display = 'block';
            document.getElementById('delivery-info-box').style.display = 'grid';
            document.getElementById('modal-delete-action-btn').style.display = 'block';
            document.getElementById('modal-submit-action-btn').innerText = "💾 Save Changes";
            
            overlay.classList.add('active');
        }

        function triggerDeleteAsset() {
            if (confirm("Are you absolutely sure you want to permanently delete this product from warehouse desks?")) {
                actionField.value = "delete_product";
                crudForm.submit();
            }
        }

        function hideModal() {
            overlay.classList.remove('active');
        }

        function closeModalOverlay(e) {
            if(e.target === overlay) hideModal();
        }
    </script>
</body>
</html>