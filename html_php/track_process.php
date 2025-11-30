<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.html");
    exit;
}

$userid = $_SESSION['userid'];
$literatureid = $_POST['literatureid'];
$status = $_POST['status'];

// Check if already exists
$check_q = "SELECT * FROM tracks WHERE userid = ? AND literatureid = ?";
$stmt = $conn->prepare($check_q);
$stmt->bind_param("ii", $userid, $literatureid);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    // Insert new
    $insert_q = "INSERT INTO tracks (userid, literatureid, status) VALUES (?, ?, ?)";
    $stmt2 = $conn->prepare($insert_q);
    $stmt2->bind_param("iis", $userid, $literatureid, $status);
    $stmt2->execute();
} else {
    // Update existing
    $update_q = "UPDATE tracks SET status = ? WHERE userid = ? AND literatureid = ?";
    $stmt3 = $conn->prepare($update_q);
    $stmt3->bind_param("sii", $status, $userid, $literatureid);
    $stmt3->execute();
}

header("Location: profile.php");
exit;
?>

