<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];

    // Check if username already exists
    $check = $conn->prepare("SELECT userid FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Username already exists. Choose another.";
        exit;
    }

    $sql = "INSERT INTO users (username, pass, email, isapproved, signupdate)
            VALUES (?, ?, ?, 0, CURDATE())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $email);

    if ($stmt->execute()) {
        echo "Signup successful! Wait for admin approval.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

