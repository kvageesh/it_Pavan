<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    redirect('list.php');
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];
$query = "SELECT * FROM printers WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$printer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$printer) {
    redirect('list.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateQuery = "UPDATE printers SET asset_tag = :asset_tag, serial_number = :serial_number, 
                    brand = :brand, model = :model, printer_type = :printer_type, ip_address = :ip_address,
                    status = :status, location = :location, assigned_department = :assigned_department,
                    notes = :notes WHERE id = :id";
    
    $updateStmt = $db->prepare($updateQuery);
    $params = $_POST;
    $params[':id'] = $id;
    
    try {
        $updateStmt->execute($params);
        $_SESSION['success'] = "Printer updated successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit Printer</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Asset Tag *</label>
                    <input type="text" name="asset_tag" class="form-control" value="<?php echo htmlspecialchars($printer['asset_tag']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Serial Number *</label>
                    <input type="text" name="serial_number" class="form-control" value="<?php echo htmlspecialchars($printer['serial_number']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Brand *</label>
                    <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($printer['brand']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model *</label>
                    <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($printer['model']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Printer Type</label>
                    <select name="printer_type" class="form-select">
                        <option value="Laser" <?php echo $printer['printer_type'] == 'Laser' ? 'selected' : ''; ?>>Laser</option>
                        <option value="Inkjet" <?php echo $printer['printer_type'] == 'Inkjet' ? 'selected' : ''; ?>>Inkjet</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>IP Address</label>
                    <input type="text" name="ip_address" class="form-control" value="<?php echo htmlspecialchars($printer['ip_address']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="In Stock" <?php echo $printer['status'] == 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                        <option value="Assigned" <?php echo $printer['status'] == 'Assigned' ? 'selected' : ''; ?>>Assigned</option>
                        <option value="Maintenance" <?php echo $printer['status'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="Scrap" <?php echo $printer['status'] == 'Scrap' ? 'selected' : ''; ?>>Scrap</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($printer['location']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned Department</label>
                    <select name="assigned_department" class="form-select">
                        <option value="">Select</option>
                        <option <?php echo $printer['assigned_department'] == 'IT' ? 'selected' : ''; ?>>IT</option>
                        <option <?php echo $printer['assigned_department'] == 'HR' ? 'selected' : ''; ?>>HR</option>
                        <option <?php echo $printer['assigned_department'] == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                        <option <?php echo $printer['assigned_department'] == 'Operations' ? 'selected' : ''; ?>>Operations</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($printer['notes']); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Printer</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>