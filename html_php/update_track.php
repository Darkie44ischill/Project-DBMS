<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.html");
    exit;
}

$userid = $_SESSION['userid'];
$literatureid = $_POST['literatureid'];
$new_status = $_POST['new_status'];

$update_q = "UPDATE tracks SET status = ? WHERE userid = ? AND literatureid = ?";
$stmt = $conn->prepare($update_q);
$stmt->bind_param("sii", $new_status, $userid, $literatureid);
$stmt->execute();

header("Location: profile.php");
exit;
?>

