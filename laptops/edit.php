<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    redirect('list.php');
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];
$query = "SELECT * FROM laptops WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$laptop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$laptop) {
    redirect('list.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateQuery = "UPDATE laptops SET asset_tag = :asset_tag, serial_number = :serial_number, 
                    brand = :brand, model = :model, processor = :processor, ram = :ram, 
                    storage = :storage, storage_type = :storage_type, operating_system = :operating_system,
                    status = :status, department = :department, assigned_to = :assigned_to,
                    location = :location, purchase_date = :purchase_date, warranty_expiry = :warranty_expiry,
                    notes = :notes WHERE id = :id";
    
    $updateStmt = $db->prepare($updateQuery);
    $params = $_POST;
    $params[':id'] = $id;
    
    try {
        $updateStmt->execute($params);
        $_SESSION['success'] = "Laptop updated successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit Laptop</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Asset Tag *</label>
                    <input type="text" name="asset_tag" class="form-control" value="<?php echo htmlspecialchars($laptop['asset_tag']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number *</label>
                    <input type="text" name="serial_number" class="form-control" value="<?php echo htmlspecialchars($laptop['serial_number']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Brand *</label>
                    <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($laptop['brand']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model *</label>
                    <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($laptop['model']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Processor</label>
                    <select name="processor" class="form-select">
                        <option value="">Select</option>
                        <option <?php echo $laptop['processor'] == 'Intel i3' ? 'selected' : ''; ?>>Intel i3</option>
                        <option <?php echo $laptop['processor'] == 'Intel i5' ? 'selected' : ''; ?>>Intel i5</option>
                        <option <?php echo $laptop['processor'] == 'Intel i7' ? 'selected' : ''; ?>>Intel i7</option>
                        <option <?php echo $laptop['processor'] == 'Intel i9' ? 'selected' : ''; ?>>Intel i9</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>RAM</label>
                    <select name="ram" class="form-select">
                        <option <?php echo $laptop['ram'] == '4GB' ? 'selected' : ''; ?>>4GB</option>
                        <option <?php echo $laptop['ram'] == '8GB' ? 'selected' : ''; ?>>8GB</option>
                        <option <?php echo $laptop['ram'] == '16GB' ? 'selected' : ''; ?>>16GB</option>
                        <option <?php echo $laptop['ram'] == '32GB' ? 'selected' : ''; ?>>32GB</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage</label>
                    <input type="text" name="storage" class="form-control" value="<?php echo htmlspecialchars($laptop['storage']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Storage Type</label>
                    <select name="storage_type" class="form-select">
                        <option <?php echo $laptop['storage_type'] == 'SSD' ? 'selected' : ''; ?>>SSD</option>
                        <option <?php echo $laptop['storage_type'] == 'HDD' ? 'selected' : ''; ?>>HDD</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Operating System</label>
                    <input type="text" name="operating_system" class="form-control" value="<?php echo htmlspecialchars($laptop['operating_system']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option <?php echo $laptop['status'] == 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                        <option <?php echo $laptop['status'] == 'Assigned' ? 'selected' : ''; ?>>Assigned</option>
                        <option <?php echo $laptop['status'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option <?php echo $laptop['status'] == 'Scrap' ? 'selected' : ''; ?>>Scrap</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Department</label>
                    <select name="department" class="form-select">
                        <option value="">Select</option>
                        <option <?php echo $laptop['department'] == 'IT' ? 'selected' : ''; ?>>IT</option>
                        <option <?php echo $laptop['department'] == 'HR' ? 'selected' : ''; ?>>HR</option>
                        <option <?php echo $laptop['department'] == 'GPM' ? 'selected' : ''; ?>>IT</option>
                        <option <?php echo $laptop['department'] == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                        <option <?php echo $laptop['department'] == 'Operations' ? 'selected' : ''; ?>>Operations</option>
                        <option <?php echo $laptop['department'] == 'GPM' ? 'selected' : ''; ?>>GPM</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned To</label>
                    <input type="text" name="assigned_to" class="form-control" value="<?php echo htmlspecialchars($laptop['assigned_to']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($laptop['location']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="<?php echo $laptop['purchase_date']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Warranty Expiry</label>
                    <input type="date" name="warranty_expiry" class="form-control" value="<?php echo $laptop['warranty_expiry']; ?>">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($laptop['notes']); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Laptop</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>