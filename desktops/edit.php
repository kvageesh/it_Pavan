<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];
$query = "SELECT * FROM desktops WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$desktop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$desktop) {
    header("Location: list.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateQuery = "UPDATE desktops SET 
                    asset_tag = :asset_tag, 
                    serial_number = :serial_number, 
                    brand = :brand, 
                    model = :model, 
                    processor = :processor, 
                    ram = :ram, 
                    storage = :storage, 
                    storage_type = :storage_type, 
                    operating_system = :operating_system,
                    form_factor = :form_factor,
                    graphics_card = :graphics_card,
                    status = :status, 
                    department = :department, 
                    assigned_to = :assigned_to,
                    location = :location, 
                    purchase_date = :purchase_date, 
                    warranty_expiry = :warranty_expiry,
                    notes = :notes 
                    WHERE id = :id";
    
    $updateStmt = $db->prepare($updateQuery);
    $params = $_POST;
    $params[':id'] = $id;
    
    try {
        $updateStmt->execute($params);
        $_SESSION['success'] = "Desktop updated successfully!";
        header("Location: list.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Desktop</h4>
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
                    <input type="text" name="asset_tag" class="form-control" value="<?php echo htmlspecialchars($desktop['asset_tag']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number <span class="text-danger">*</span></label>
                    <input type="text" name="serial_number" class="form-control" value="<?php echo htmlspecialchars($desktop['serial_number']); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Brand <span class="text-danger">*</span></label>
                    <select name="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <option <?php echo $desktop['brand'] == 'Dell' ? 'selected' : ''; ?>>Dell</option>
                        <option <?php echo $desktop['brand'] == 'HP' ? 'selected' : ''; ?>>HP</option>
                        <option <?php echo $desktop['brand'] == 'Lenovo' ? 'selected' : ''; ?>>Lenovo</option>
                        <option <?php echo $desktop['brand'] == 'Apple' ? 'selected' : ''; ?>>Apple</option>
                        <option <?php echo $desktop['brand'] == 'Acer' ? 'selected' : ''; ?>>Acer</option>
                        <option <?php echo $desktop['brand'] == 'Asus' ? 'selected' : ''; ?>>Asus</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model <span class="text-danger">*</span></label>
                    <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($desktop['model']); ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Form Factor</label>
                    <select name="form_factor" class="form-select">
                        <option <?php echo $desktop['form_factor'] == 'Tower' ? 'selected' : ''; ?>>Tower</option>
                        <option <?php echo $desktop['form_factor'] == 'Mini Tower' ? 'selected' : ''; ?>>Mini Tower</option>
                        <option <?php echo $desktop['form_factor'] == 'Small Form Factor' ? 'selected' : ''; ?>>Small Form Factor</option>
                        <option <?php echo $desktop['form_factor'] == 'All-in-One' ? 'selected' : ''; ?>>All-in-One</option>
                        <option <?php echo $desktop['form_factor'] == 'Micro' ? 'selected' : ''; ?>>Micro</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Graphics Card</label>
                    <input type="text" name="graphics_card" class="form-control" value="<?php echo htmlspecialchars($desktop['graphics_card']); ?>" placeholder="e.g., NVIDIA GTX 1660, Intel UHD">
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
                            <option <?php echo $desktop['processor'] == 'Intel Core i3' ? 'selected' : ''; ?>>Intel Core i3</option>
                            <option <?php echo $desktop['processor'] == 'Intel Core i5' ? 'selected' : ''; ?>>Intel Core i5</option>
                            <option <?php echo $desktop['processor'] == 'Intel Core i7' ? 'selected' : ''; ?>>Intel Core i7</option>
                            <option <?php echo $desktop['processor'] == 'Intel Core i9' ? 'selected' : ''; ?>>Intel Core i9</option>
                        </optgroup>
                        <optgroup label="AMD">
                            <option <?php echo $desktop['processor'] == 'AMD Ryzen 3' ? 'selected' : ''; ?>>AMD Ryzen 3</option>
                            <option <?php echo $desktop['processor'] == 'AMD Ryzen 5' ? 'selected' : ''; ?>>AMD Ryzen 5</option>
                            <option <?php echo $desktop['processor'] == 'AMD Ryzen 7' ? 'selected' : ''; ?>>AMD Ryzen 7</option>
                            <option <?php echo $desktop['processor'] == 'AMD Ryzen 9' ? 'selected' : ''; ?>>AMD Ryzen 9</option>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>RAM</label>
                    <select name="ram" class="form-select">
                        <option <?php echo $desktop['ram'] == '4GB' ? 'selected' : ''; ?>>4GB</option>
                        <option <?php echo $desktop['ram'] == '8GB' ? 'selected' : ''; ?>>8GB</option>
                        <option <?php echo $desktop['ram'] == '16GB' ? 'selected' : ''; ?>>16GB</option>
                        <option <?php echo $desktop['ram'] == '32GB' ? 'selected' : ''; ?>>32GB</option>
                        <option <?php echo $desktop['ram'] == '64GB' ? 'selected' : ''; ?>>64GB</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage</label>
                    <input type="text" name="storage" class="form-control" value="<?php echo htmlspecialchars($desktop['storage']); ?>" placeholder="e.g., 256GB, 512GB">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage Type</label>
                    <select name="storage_type" class="form-select">
                        <option <?php echo $desktop['storage_type'] == 'SSD' ? 'selected' : ''; ?>>SSD</option>
                        <option <?php echo $desktop['storage_type'] == 'HDD' ? 'selected' : ''; ?>>HDD</option>
                        <option <?php echo $desktop['storage_type'] == 'NVMe' ? 'selected' : ''; ?>>NVMe</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Operating System</label>
                    <select name="operating_system" class="form-select">
                        <option <?php echo $desktop['operating_system'] == 'Windows 10 Pro' ? 'selected' : ''; ?>>Windows 10 Pro</option>
                        <option <?php echo $desktop['operating_system'] == 'Windows 11 Pro' ? 'selected' : ''; ?>>Windows 11 Pro</option>
                        <option <?php echo $desktop['operating_system'] == 'Windows 10 Home' ? 'selected' : ''; ?>>Windows 10 Home</option>
                        <option <?php echo $desktop['operating_system'] == 'Windows 11 Home' ? 'selected' : ''; ?>>Windows 11 Home</option>
                        <option <?php echo $desktop['operating_system'] == 'Ubuntu' ? 'selected' : ''; ?>>Ubuntu</option>
                        <option <?php echo $desktop['operating_system'] == 'macOS' ? 'selected' : ''; ?>>macOS</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="In Stock" <?php echo $desktop['status'] == 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                        <option value="Assigned" <?php echo $desktop['status'] == 'Assigned' ? 'selected' : ''; ?>>Assigned</option>
                        <option value="Maintenance" <?php echo $desktop['status'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="Scrap" <?php echo $desktop['status'] == 'Scrap' ? 'selected' : ''; ?>>Scrap</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Department</label>
                    <select name="department" class="form-select">
                        <option value="">Select Department</option>
                        <option <?php echo $desktop['department'] == 'IT' ? 'selected' : ''; ?>>IT</option>
                        <option <?php echo $desktop['department'] == 'HR' ? 'selected' : ''; ?>>HR</option>
                        <option <?php echo $desktop['department'] == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                        <option <?php echo $desktop['department'] == 'Operations' ? 'selected' : ''; ?>>Operations</option>
                        <option <?php echo $desktop['department'] == 'Sales' ? 'selected' : ''; ?>>Sales</option>
                        <option <?php echo $desktop['department'] == 'Marketing' ? 'selected' : ''; ?>>Marketing</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned To</label>
                    <input type="text" name="assigned_to" class="form-control" value="<?php echo htmlspecialchars($desktop['assigned_to']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($desktop['location']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="<?php echo $desktop['purchase_date']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Warranty Expiry</label>
                    <input type="date" name="warranty_expiry" class="form-control" value="<?php echo $desktop['warranty_expiry']; ?>">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($desktop['notes']); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">Update Desktop</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>