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

<!-- USER MENU (TOP CENTER) -->
<div class="user-menu-container">

    <!-- Central user button -->
    <button class="user-button">
        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
    </button>

    <!-- PERFECT CURVED SEMICIRCLE USING TRUE ARCS -->
    <svg class="semicircle-svg" width="300" height="155" viewBox="0 0 300 155">

        <!-- SECTOR 1 (0° → 60°) -->
        <a href="profile.php" class="sector sector1">
            <path d="M150,150 L250,150 
                     A125,125 0 0 1 200,64.6 Z"/>
            <text x="173" y="130" class="sector-label">Profile</text>
        </a>

        <!-- SECTOR 2 (60° → 120°) -->
        <a href="upload.php" class="sector sector2">
            <path d="M150,150 L200,64.6 
                     A125,125 0 0 1 100,64.6 Z"/>
            <text x="123" y="95" class="sector-label">Upload</text>
        </a>

        <!-- SECTOR 3 (120° → 180°) -->
        <a href="logout.php" class="sector sector3">
            <path d="M150,150 L100,64.6 
                     A125,125 0 0 1 50,150 Z"/>
            <text x="78" y="130" class="sector-label">Logout</text>
        </a>

    </svg>
</div>


<!-- HEADER -->
<header>
    <div class="logo">
        <a href="index.php"><h1>Fics4All</h1></a>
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
</footer>

<script>
document.getElementById("filterBtn").onclick = () => {
    document.getElementById("filterMenu").classList.toggle("hidden");
};
</script>

</body>
</html>

