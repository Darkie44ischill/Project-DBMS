<?php
session_start();
include 'db.php';

// Must be logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.html");
    exit;
}

// Must have a valid book id
if (!isset($_GET['book_id'])) {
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

if (!$book) {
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

// Fetch all reviews
$review_q = "
    SELECT r.rating, r.comment, r.reviewdate, u.username
    FROM reviews r
    JOIN users u ON r.userid = u.userid
    WHERE r.literatureid = ?
";
$stmt3 = $conn->prepare($review_q);
$stmt3->bind_param("i", $book_id);
$stmt3->execute();
$reviews = $stmt3->get_result();

?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $book['title'] ?></title>
    <link rel="stylesheet" href="style3.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="logo-box">
        <a href="index.php"><h1>Fics4All</h1></a>
        <p class="tagline">this is a tagline, this is a tagline.</p>
    </div>
</header>


<!-- MAIN CONTENT -->
<div class="book-container">

    <!-- LEFT: COVER -->
    <div class="book-cover">
        <img src="<?= $book['cover_image'] ?>" alt="Cover Image">
    </div>

    <!-- RIGHT: INFO -->
    <div class="book-info">
        <h2><?= $book['title'] ?></h2>

        <p><strong>Author:</strong> <?= $book['author'] ?></p>
        <p><strong>Summary:</strong><br><?= $book['summary'] ?></p>

        <p><strong>Average Rating:</strong> ⭐ <?= $average_rating ?></p>

        <!-- READ BUTTON -->
        <a href="<?= $book['filepath'] ?>" target="_blank">
            <button class="read-btn">Read</button>
        </a>
    </div>
</div>


<!-- REVIEW SECTION -->
<div class="review-section">
    <h2>Reviews</h2>

    <?php if ($reviews->num_rows > 0): ?>
        <?php while ($r = $reviews->fetch_assoc()): ?>
            <div class="review-box">
                <p class="review-user"><?= $r['username'] ?> — ⭐ <?= $r['rating'] ?></p>
                <p class="review-comment"><?= $r['comment'] ?></p>
                <p class="review-date"><?= $r['reviewdate'] ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-reviews">No reviews yet.</p>
    <?php endif; ?>

    <a href="review.php?book_id=<?= $book_id ?>">
        <button class="review-btn">Write a Review</button>
    </a>
</div>


<!-- CATALOG ACTIONS -->
<div class="catalog-section">
    <h2>Catalog</h2>

    <form action="track_process.php" method="POST">
        <input type="hidden" name="literatureid" value="<?= $book_id ?>">

        <button name="status" value="want_to_read" class="catalog-btn">Want to Read</button>
        <button name="status" value="reading" class="catalog-btn">Reading</button>
        <button name="status" value="completed" class="catalog-btn">Completed</button>
    </form>
</div>


<!-- FOOTER -->
<footer class="footer">
    <p>© 2025 Fics4All — All rights reserved.</p>
    <a href="index.php"><button class="catalog-btn">Go Back</button></a>
</footer>

</body>
</html>

