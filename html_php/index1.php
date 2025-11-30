<?php
session_start();
include 'db.php';

// User must be logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.html");
    exit;
}

// Fetch all genres
$genreQuery = "SELECT * FROM genre";
$genres = $conn->query($genreQuery);

// Handle search & filters
$search = $_GET['search'] ?? "";
$selectedGenres = $_GET['genres'] ?? [];
$sort = $_GET['sort'] ?? "";

// --- MAIN QUERY ---
$sql = "
SELECT DISTINCT l.literatureid, l.title, l.cover_image,
(SELECT AVG(rating) FROM reviews WHERE literatureid = l.literatureid) AS avg_rating
FROM literature l
LEFT JOIN literaturegenre lg ON l.literatureid = lg.literatureid
WHERE l.isapproved = 1
";

// Search title
if (!empty($search)) {
    $sql .= " AND (l.title LIKE '%$search%' OR l.author LIKE '%$search%') ";
}

// Genres
if (!empty($selectedGenres)) {
    $genreList = implode(",", array_map('intval', $selectedGenres));
    $sql .= " AND lg.genreid IN ($genreList)";
}

// Sorting
if ($sort == "high") {
    $sql .= " ORDER BY avg_rating DESC";
} elseif ($sort == "low") {
    $sql .= " ORDER BY avg_rating ASC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fics4All</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<!-- HEADER -->
<header>
    <div class="logo">
        <h1>Fics4All</h1>
        <p>this is a tagline, this is a tagline.</p>
    </div>

    <div class="header-right">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search books or authors..."
                   value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="search-btn">Search</button>
        </form>

        <button id="filterBtn" class="filter-btn">Filters</button>
    </div>
</header>

<!-- DROPDOWN FILTER MENU -->
<div id="filterMenu" class="filter-menu hidden">
    <form method="GET">
        <h3>Genre</h3>
        <?php while ($g = $genres->fetch_assoc()): ?>
            <label>
                <input type="checkbox" name="genres[]" value="<?= $g['genreid'] ?>"
                <?= in_array($g['genreid'], $selectedGenres) ? "checked" : "" ?>>
                <?= $g['genrename'] ?>
            </label><br>
        <?php endwhile; ?>

        <h3>Sort by Rating</h3>
        <select name="sort">
            <option value="">None</option>
            <option value="high" <?= $sort=="high"?"selected":"" ?>>High → Low</option>
            <option value="low" <?= $sort=="low"?"selected":"" ?>>Low → High</option>
        </select>

        <br><br>
        <button type="submit" class="apply-btn">Apply Filters</button>
    </form>
</div>

<!-- MAIN BOOK GRID -->
<div class="main-content">
    <div class="book-grid">

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $rating = $row['avg_rating'] ? round($row['avg_rating'], 1) : "0";

                echo "
                <div class='book-card'>
                    <a href='book.php?book_id=" . $row['literatureid'] . "'>
                        <img src='" . $row['cover_image'] . "'>
                        <h3>" . $row['title'] . "</h3>
                        <p>⭐ $rating</p>
                    </a>
                </div>
                ";
            }
        } else {
            echo "<p>No books match your filters.</p>";
        }
        ?>

    </div>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2025 Fics4All — All rights reserved</p>
    <a href="logout.php" class="logout-btn">Logout</a>
</footer>

<script>
document.getElementById("filterBtn").onclick = () => {
    document.getElementById("filterMenu").classList.toggle("hidden");
};
</script>

</body>
</html>

