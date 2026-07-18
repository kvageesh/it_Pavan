<?php
require_once '../config/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO networks (asset_tag, device_type, brand, model, ip_address, mac_address, firmware_version, status, location, notes) 
              VALUES (:asset_tag, :device_type, :brand, :model, :ip_address, :mac_address, :firmware_version, :status, :location, :notes)";
    
    $stmt = $db->prepare($query);
    
    try {
        $stmt->execute($_POST);
        $_SESSION['success'] = "Network device added successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Add Network Device</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Asset Tag *</label>
                    <input type="text" name="asset_tag" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Device Type *</label>
                    <select name="device_type" class="form-select" required>
                        <option value="">Select</option>
                        <option value="Router">Router</option>
                        <option value="Switch">Switch</option>
                        <option value="Firewall">Firewall</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Brand *</label>
                    <input type="text" name="brand" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model *</label>
                    <input type="text" name="model" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>IP Address</label>
                    <input type="text" name="ip_address" class="form-control" placeholder="192.168.1.1">
                </div>
                <div class="col-md-6 mb-3">
                    <label>MAC Address</label>
                    <input type="text" name="mac_address" class="form-control" placeholder="00:1A:2B:3C:4D:5E">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Firmware Version</label>
                    <input type="text" name="firmware_version" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="In Stock">In Stock</option>
                        <option value="Assigned">Assigned</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Scrap">Scrap</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Device</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>