<?php
require_once '../config/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO printers (asset_tag, serial_number, brand, model, printer_type, ip_address, status, location, assigned_department, notes) 
              VALUES (:asset_tag, :serial_number, :brand, :model, :printer_type, :ip_address, :status, :location, :assigned_department, :notes)";
    
    $stmt = $db->prepare($query);
    
    try {
        $stmt->execute($_POST);
        $_SESSION['success'] = "Printer added successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Add New Printer</h4>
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
                    <label>Serial Number *</label>
                    <input type="text" name="serial_number" class="form-control" required>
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
                    <label>Printer Type</label>
                    <select name="printer_type" class="form-select">
                        <option value="Laser">Laser</option>
                        <option value="Inkjet">Inkjet</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>IP Address</label>
                    <input type="text" name="ip_address" class="form-control" placeholder="192.168.1.100">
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
                <div class="col-md-6 mb-3">
                    <label>Assigned Department</label>
                    <select name="assigned_department" class="form-select">
                        <option value="">Select</option>
                        <option>IT</option>
                        <option>HR</option>
                        <option>Finance</option>
                        <option>Operations</option>
                        <option>Sales</option>
                        <option>Marketing</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Printer</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>