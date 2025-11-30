<?php
include 'db.php';

if (!isset($_GET['book_id'])) {
    echo "Invalid Book ID.";
    exit;
}

$id = intval($_GET['book_id']);

$sql = "UPDATE literature SET isapproved = 1 WHERE literatureid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

echo "Book approved successfully!";
header("Location: admin_dashboard.php");
exit;
?>

