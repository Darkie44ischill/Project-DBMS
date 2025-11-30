<?php
session_start();
include 'db.php';

// Must be logged in
if(!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

if(!isset($_GET['book_id'])) {
    echo "Invalid book ID.";
    exit;
}

$book_id = intval($_GET['book_id']);

// Fetch book info
$query = "SELECT * FROM literature WHERE literatureid = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if(!$book) {
    echo "Book not found.";
    exit;
}

// Fetch average rating
$avg_q = "SELECT AVG(rating) AS avg_rating FROM reviews WHERE literatureid = ?";
$stmt2 = $conn->prepare($avg_q);
$stmt2->bind_param("i", $book_id);
$stmt2->execute();
$avg = $stmt2->get_result()->fetch_assoc();
$average_rating = $avg['avg_rating'] ? round($avg['avg_rating'], 1) : 0;


?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $book['title']; ?></title>
</head>
<body>

<h1><?php echo $book['title']; ?></h1>

<img src="<?php echo $book['cover_image']; ?>" width="180">

<p><strong>Author:</strong> <?php echo $book['author']; ?></p>
<p><strong>Summary:</strong> <?php echo $book['summary']; ?></p>
<p><strong>Average Rating:</strong> <?php echo $average_rating; ?> ⭐</p>

<br>
<a href="review.php?book_id=<?php echo $book_id; ?>">
    <button>Write a Review</button>
</a>

</body>
</html>

