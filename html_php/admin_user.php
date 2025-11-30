<?php
include "db.php";

$userid = $_POST['userid'];

$sql = "UPDATE users SET isapproved = 1 WHERE userid = $userid";

if ($conn->query($sql)) {
    echo "User approved!";
} else {
    echo "Error: " . $conn->error;
}
?>

