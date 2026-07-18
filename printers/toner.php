<?php
require_once '../config/db.php';
include '../includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get printer ID from URL
$printer_id = $_GET['printer_id'] ?? 0;

// Get printer details
$printer_query = "SELECT * FROM printers WHERE id = :id";
$printer_stmt = $db->prepare($printer_query);
$printer_stmt->execute([':id' => $printer_id]);
$printer = $printer_stmt->fetch(PDO::FETCH_ASSOC);

if (!$printer) {
    $_SESSION['error'] = "Printer not found!";
    header("Location: list.php");
    exit();
}

// Handle Add Toner
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO toner_management (printer_id, toner_model, toner_color, quantity, 
                  purchase_date, expiry_date, cost, vendor, status, notes) 
                  VALUES (:printer_id, :toner_model, :toner_color, :quantity, :purchase_date, 
                  :expiry_date, :cost, :vendor, :status, :notes)";
        
        $stmt = $db->prepare($query);
        $params = [
            ':printer_id' => $printer_id,
            ':toner_model' => $_POST['toner_model'],
            ':toner_color' => $_POST['toner_color'],
            ':quantity' => $_POST['quantity'],
            ':purchase_date' => $_POST['purchase_date'],
            ':expiry_date' => $_POST['expiry_date'],
            ':cost' => $_POST['cost'],
            ':vendor' => $_POST['vendor'],
            ':status' => $_POST['status'],
            ':notes' => $_POST['notes']
        ];
        
        try {
            $stmt->execute($params);
            $_SESSION['success'] = "Toner added successfully!";
            header("Location: toner.php?printer_id=" . $printer_id);
            exit();
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    } elseif ($_POST['action'] == 'delete') {
        $query = "DELETE FROM toner_management WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([':id' => $_POST['toner_id']]);
        $_SESSION['success'] = "Toner deleted successfully!";
        header("Location: toner.php?printer_id=" . $printer_id);
        exit();
    }
}

// Get toner history for this printer
$toner_query = "SELECT * FROM toner_management WHERE printer_id = :printer_id ORDER BY added_date DESC";
$toner_stmt = $db->prepare($toner_query);
$toner_stmt->execute([':printer_id' => $printer_id]);
$toners = $toner_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$total_toners = count($toners);
$total_cost = array_sum(array_column($toners, 'cost'));
$in_stock = count(array_filter($toners, function($t) { return $t['status'] == 'In Stock'; }));
$installed = count(array_filter($toners, function($t) { return $t['status'] == 'Installed'; }));
?>

<style>
    .toner-stats {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 15px;
        color: white;
        margin-bottom: 20px;
    }
    .toner-card {
        border-left: 4px solid;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    .toner-card:hover {
        transform: translateX(5px);
    }
    .toner-color-black { border-left-color: #2c3e50; }
    .toner-color-cyan { border-left-color: #00bcd4; }
    .toner-color-magenta { border-left-color: #e91e63; }
    .toner-color-yellow { border-left-color: #ffc107; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-printer"></i> Toner Management
            <small class="text-muted">- <?php echo htmlspecialchars($printer['brand'] . ' ' . $printer['model']); ?></small>
        </h2>
        <p class="text-muted mb-0">Asset Tag: <?php echo htmlspecialchars($printer['asset_tag']); ?></p>
    </div>
    <div>
        <a href="list.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Printers
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTonerModal">
            <i class="bi bi-plus-circle"></i> Add Toner
        </button>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="toner-stats text-center">
            <i class="bi bi-cart fs-1"></i>
            <h3><?php echo $total_toners; ?></h3>
            <small>Total Toners</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="toner-stats text-center" style="background: linear-gradient(135deg, #28a745, #20c997);">
            <i class="bi bi-box-seam fs-1"></i>
            <h3><?php echo $in_stock; ?></h3>
            <small>In Stock</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="toner-stats text-center" style="background: linear-gradient(135deg, #007bff, #00bcd4);">
            <i class="bi bi-printer fs-1"></i>
            <h3><?php echo $installed; ?></h3>
            <small>Installed</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="toner-stats text-center" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
            <i class="bi bi-currency-dollar fs-1"></i>
            <h3>$<?php echo number_format($total_cost, 2); ?></h3>
            <small>Total Cost</small>
        </div>
    </div>
</div>

<!-- Toner List -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-list-check"></i> Toner History</h5>
    </div>
    <div class="card-body">
        <?php if(empty($toners)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart fs-1 text-muted"></i>
                <p class="text-muted mt-2">No toner records found for this printer.</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTonerModal">
                    <i class="bi bi-plus-circle"></i> Add First Toner
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Toner Model</th>
                            <th>Color</th>
                            <th>Quantity</th>
                            <th>Purchase Date</th>
                            <th>Added Date</th>
                            <th>Expiry Date</th>
                            <th>Cost</th>
                            <th>Vendor</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($toners as $toner): ?>
                        <tr>
                            <td><?php echo $toner['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($toner['toner_model']); ?></strong></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $toner['toner_color'] == 'Black' ? 'dark' : 
                                        ($toner['toner_color'] == 'Cyan' ? 'info' : 
                                        ($toner['toner_color'] == 'Magenta' ? 'danger' : 'warning')); 
                                ?>">
                                    <?php echo $toner['toner_color']; ?>
                                </span>
                            </td>
                            <td><?php echo $toner['quantity']; ?></td>
                            <td><?php echo $toner['purchase_date'] ? date('Y-m-d', strtotime($toner['purchase_date'])) : '-'; ?></td>
                            <td><?php echo date('Y-m-d', strtotime($toner['added_date'])); ?></td>
                            <td><?php echo $toner['expiry_date'] ? date('Y-m-d', strtotime($toner['expiry_date'])) : '-'; ?></td>
                            <td>$<?php echo number_format($toner['cost'], 2); ?></td>
                            <td><?php echo htmlspecialchars($toner['vendor']) ?: '-'; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo str_replace(' ', '-', $toner['status']); ?>">
                                    <?php echo $toner['status']; ?>
                                </span>
                             </td>
                            <td>
                                <button class="btn btn-sm btn-danger" onclick="deleteToner(<?php echo $toner['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                             </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Toner Modal -->
<div class="modal fade" id="addTonerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-cart-plus"></i> Add Toner for <?php echo htmlspecialchars($printer['brand'] . ' ' . $printer['model']); ?>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Toner Model <span class="text-danger">*</span></label>
                            <input type="text" name="toner_model" class="form-control" placeholder="e.g., HP 85A, CF283A" required>
                            <small class="text-muted">Compatible toner cartridge model</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Toner Color</label>
                            <select name="toner_color" class="form-select">
                                <option value="Black">? Black</option>
                                <option value="Cyan">?? Cyan</option>
                                <option value="Magenta">?? Magenta</option>
                                <option value="Yellow">?? Yellow</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Purchase Date</label>
                            <input type="date" name="purchase_date" class="form-control">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Cost ($)</label>
                            <input type="number" name="cost" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Vendor/Supplier</label>
                            <input type="text" name="vendor" class="form-control" placeholder="e.g., Amazon, Office Depot">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="In Stock">?? In Stock</option>
                                <option value="Installed">??? Installed</option>
                                <option value="Low">?? Low</option>
                                <option value="Empty">? Empty</option>
                                <option value="Scrap">??? Scrap</option>
                            </select>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Additional notes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Toner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deleteToner(tonerId) {
    if (confirm('Are you sure you want to delete this toner record?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="toner_id" value="' + tonerId + '">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include '../includes/footer.php'; ?>