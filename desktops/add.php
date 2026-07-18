<?php
require_once '../config/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO desktops (asset_tag, serial_number, brand, model, processor, ram, storage, 
              storage_type, operating_system, form_factor, graphics_card, status, department, 
              assigned_to, location, purchase_date, warranty_expiry, notes) 
              VALUES (:asset_tag, :serial_number, :brand, :model, :processor, :ram, :storage, 
              :storage_type, :operating_system, :form_factor, :graphics_card, :status, :department, 
              :assigned_to, :location, :purchase_date, :warranty_expiry, :notes)";
    
    $stmt = $db->prepare($query);
    
    try {
        $stmt->execute($_POST);
        $_SESSION['success'] = "Desktop added successfully!";
        header("Location: list.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-pc-display"></i> Add New Desktop</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <h5 class="text-primary"><i class="bi bi-info-circle"></i> Basic Information</h5>
                    <hr>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Asset Tag <span class="text-danger">*</span></label>
                    <input type="text" name="asset_tag" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number <span class="text-danger">*</span></label>
                    <input type="text" name="serial_number" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Brand <span class="text-danger">*</span></label>
                    <select name="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <option>Dell</option>
                        <option>HP</option>
                        <option>Lenovo</option>
                        <option>Apple</option>
                        <option>Acer</option>
                        <option>Asus</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model <span class="text-danger">*</span></label>
                    <input type="text" name="model" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Form Factor</label>
                    <select name="form_factor" class="form-select">
                        <option value="Tower">Tower</option>
                        <option value="Mini Tower">Mini Tower</option>
                        <option value="Small Form Factor">Small Form Factor</option>
                        <option value="All-in-One">All-in-One</option>
                        <option value="Micro">Micro</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Graphics Card</label>
                    <input type="text" name="graphics_card" class="form-control" placeholder="e.g., NVIDIA GTX 1660, Intel UHD">
                </div>
                
                <div class="col-md-12 mb-3 mt-3">
                    <h5 class="text-primary"><i class="bi bi-cpu"></i> Hardware Specifications</h5>
                    <hr>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label>Processor</label>
                    <select name="processor" class="form-select">
                        <option value="">Select</option>
                        <optgroup label="Intel">
                            <option>Intel Core i3</option>
                            <option>Intel Core i5</option>
                            <option>Intel Core i7</option>
                            <option>Intel Core i9</option>
                        </optgroup>
                        <optgroup label="AMD">
                            <option>AMD Ryzen 3</option>
                            <option>AMD Ryzen 5</option>
                            <option>AMD Ryzen 7</option>
                            <option>AMD Ryzen 9</option>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>RAM</label>
                    <select name="ram" class="form-select">
                        <option>4GB</option>
                        <option>8GB</option>
                        <option>16GB</option>
                        <option>32GB</option>
                        <option>64GB</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage</label>
                    <input type="text" name="storage" class="form-control" placeholder="e.g., 256GB, 512GB">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage Type</label>
                    <select name="storage_type" class="form-select">
                        <option>SSD</option>
                        <option>HDD</option>
                        <option>NVMe</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Operating System</label>
                    <select name="operating_system" class="form-select">
                        <option>Windows 10 Pro</option>
                        <option>Windows 11 Pro</option>
                        <option>Windows 10 Home</option>
                        <option>Windows 11 Home</option>
                        <option>Ubuntu</option>
                        <option>macOS</option>
                    </select>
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
                    <label>Department</label>
                    <select name="department" class="form-select">
                        <option value="">Select Department</option>
                        <option>IT</option>
                        <option>HR</option>
                        <option>Finance</option>
                        <option>Operations</option>
                        <option>Sales</option>
                        <option>Marketing</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned To</label>
                    <input type="text" name="assigned_to" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Warranty Expiry</label>
                    <input type="date" name="warranty_expiry" class="form-control">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Desktop</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>