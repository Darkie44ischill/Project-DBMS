<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
include 'db.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['pass'];

    $sql = "SELECT userid, username, pass, isapproved FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($userid, $db_username, $db_pass, $approved);
        $stmt->fetch();

        if ($approved != 1) {
            echo "Your account is not approved yet.";
            exit;
        }

        if ($password === $db_pass) {
            $_SESSION['userid'] = $userid;
            $_SESSION['username'] = $db_username;

            header("Location: index.php");
            exit;
        } else {
            echo "Incorrect password.";
        }

    } else {
        echo "Username not found.";
    }

    $stmt->close();
}
?>

<br>

<button><a href="login.html"> Go Back </a></button>
</body>
</html>

