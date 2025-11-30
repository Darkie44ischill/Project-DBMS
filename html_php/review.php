<?php
session_start();
include 'db.php';

if(!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$userid = $_SESSION['userid'];

if(!isset($_GET['book_id'])) {
    echo "Invalid book ID.";
    exit;
}

$book_id = intval($_GET['book_id']);

// Check if user already reviewed this book
$check = "SELECT * FROM reviews WHERE userid = ? AND literatureid = ?";
$stmt = $conn->prepare($check);
$stmt->bind_param("ii", $userid, $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<h2>You have already reviewed this literature.</h2>";
    exit;
}

if (isset($_POST['submit'])) {
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'];
    $reviewdate = date("Y-m-d");

    if ($rating < 1 || $rating > 5) {
        echo "Rating must be between 1 and 5.";
        exit;
    }

    $insert = "INSERT INTO reviews (userid, literatureid, reviewdate, rating, comment)
               VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insert);
    $stmt->bind_param("iisis", $userid, $book_id, $reviewdate, $rating, $comment);

    if ($stmt->execute()) {
        header("Location: book.php?book_id=$book_id");
        exit;
    } else {
        echo "Error submitting review.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Write a Review</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ======== HEADER (same as your site) ======== -->
<header class="header">
    <a href="index.php"><h1 class="logo">Fics4All</h1></a>
</header>

<!-- ======== MAIN REVIEW FORM ======== -->
<div class="auth-container">
    <h2>Write a Review</h2>

    <form method="POST" class="form-box">
        <label>Rating (1–5):</label>
        <input type="number" name="rating" min="1" max="5" required>

        <label>Comment:</label>
        <textarea name="comment" rows="5"></textarea>

        <button type="submit" name="submit">Submit Review</button>
    </form>
</div>

<!-- ======== FOOTER ======== -->
<footer class="footer">
    <p>© 2025 Fics4All copyright</p>
</footer>

</body>
</html>

