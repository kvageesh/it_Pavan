<?php
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];

// Check if desktop exists
$checkQuery = "SELECT id FROM desktops WHERE id = :id";
$checkStmt = $db->prepare($checkQuery);
$checkStmt->execute([':id' => $id]);

if ($checkStmt->rowCount() > 0) {
    $query = "DELETE FROM desktops WHERE id = :id";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([':id' => $id])) {
        $_SESSION['success'] = "Desktop deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete desktop!";
    }
} else {
    $_SESSION['error'] = "Desktop not found!";
}

header("Location: list.php");
exit();
?>