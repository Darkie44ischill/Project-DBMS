<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $adminid = $_POST['adminid'];
    $password = $_POST['password'];

    $sql = "SELECT adminid, pass FROM admin WHERE adminid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $adminid);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($db_adminid, $db_pass);
        $stmt->fetch();

        if ($password === $db_pass) {

            $_SESSION['adminid'] = $db_adminid;
            header("Location: admin_dashboard.php");
            exit;

        } else {
            echo "Incorrect password.";
        }

    } else {
        echo "Admin ID not found.";
    }

    $stmt->close();
}
?>

