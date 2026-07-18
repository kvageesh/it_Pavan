<?php
require_once '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    redirect('list.php');
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];
$query = "SELECT * FROM av_systems WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$device = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$device) {
    redirect('list.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateQuery = "UPDATE av_systems SET asset_tag = :asset_tag, device_type = :device_type,
                    brand = :brand, model = :model, resolution = :resolution, connectivity = :connectivity,
                    status = :status, location = :location, assigned_room = :assigned_room,
                    notes = :notes WHERE id = :id";
    
    $updateStmt = $db->prepare($updateQuery);
    $params = $_POST;
    $params[':id'] = $id;
    
    try {
        $updateStmt->execute($params);
        $_SESSION['success'] = "AV device updated successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit AV Device</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Asset Tag *</label>
                    <input type="text" name="asset_tag" class="form-control" value="<?php echo htmlspecialchars($device['asset_tag']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Device Type *</label>
                    <select name="device_type" class="form-select" required>
                        <option value="Projector" <?php echo $device['device_type'] == 'Projector' ? 'selected' : ''; ?>>Projector</option>
                        <option value="TV" <?php echo $device['device_type'] == 'TV' ? 'selected' : ''; ?>>TV</option>
                        <option value="VC Device" <?php echo $device['device_type'] == 'VC Device' ? 'selected' : ''; ?>>Video Conference Device</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Brand *</label>
                    <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($device['brand']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model *</label>
                    <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($device['model']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Resolution</label>
                    <input type="text" name="resolution" class="form-control" value="<?php echo htmlspecialchars($device['resolution']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Connectivity</label>
                    <input type="text" name="connectivity" class="form-control" value="<?php echo htmlspecialchars($device['connectivity']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="In Stock" <?php echo $device['status'] == 'In Stock' ? 'selected' : ''; ?>>In Stock</option>
                        <option value="Assigned" <?php echo $device['status'] == 'Assigned' ? 'selected' : ''; ?>>Assigned</option>
                        <option value="Maintenance" <?php echo $device['status'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="Scrap" <?php echo $device['status'] == 'Scrap' ? 'selected' : ''; ?>>Scrap</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($device['location']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned Room</label>
                    <input type="text" name="assigned_room" class="form-control" value="<?php echo htmlspecialchars($device['assigned_room']); ?>">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($device['notes']); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update AV Device</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>