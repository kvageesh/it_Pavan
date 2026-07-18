<?php
require_once '../config/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO av_systems (asset_tag, device_type, brand, model, resolution, connectivity, status, location, assigned_room, notes) 
              VALUES (:asset_tag, :device_type, :brand, :model, :resolution, :connectivity, :status, :location, :assigned_room, :notes)";
    
    $stmt = $db->prepare($query);
    
    try {
        $stmt->execute($_POST);
        $_SESSION['success'] = "AV device added successfully!";
        redirect('list.php');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Add AV Device</h4>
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
                        <option value="Projector">Projector</option>
                        <option value="TV">TV</option>
                        <option value="VC Device">Video Conference Device</option>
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
                    <label>Resolution</label>
                    <input type="text" name="resolution" class="form-control" placeholder="1920x1080, 4K UHD, etc.">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Connectivity</label>
                    <input type="text" name="connectivity" class="form-control" placeholder="HDMI, VGA, Wireless, etc.">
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
                    <label>Assigned Room</label>
                    <input type="text" name="assigned_room" class="form-control" placeholder="Conference Room A, Meeting Room 1, etc.">
                </div>
                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save AV Device</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>