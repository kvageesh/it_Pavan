<?php
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    redirect('list.php');
}

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];
$query = "DELETE FROM av_systems WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);

$_SESSION['success'] = "AV device deleted successfully!";
redirect('list.php');
?>