<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.html");
    exit;
}

$userid = $_SESSION['userid'];

// Fetch user info
$user_q = "SELECT username, email, signupdate FROM users WHERE userid = ?";
$stmt = $conn->prepare($user_q);
$stmt->bind_param("i", $userid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch catalog (tracks)
$cat_q = "
    SELECT t.literatureid, t.status, l.title, l.cover_image
    FROM tracks t
    JOIN literature l ON t.literatureid = l.literatureid
    WHERE t.userid = ?
";
$stmt2 = $conn->prepare($cat_q);
$stmt2->bind_param("i", $userid);
$stmt2->execute();
$catalog = $stmt2->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="profile_style.css">
</head>

<body>

<!-- HEADER (same as index but NO search/filter) -->
<header>
    <div class="logo">
        <a href="index.php"><h1>LiteratureHub</h1></a>
        <p>Your Digital Library</p>
    </div>
</header>

<div class="profile-container">

    <h2>My Profile</h2>

    <div class="user-info-box">
        <p><strong>Username:</strong> <?= $user['username'] ?></p>
        <p><strong>Email:</strong> <?= $user['email'] ?></p>
        <p><strong>Member Since:</strong> <?= $user['signupdate'] ?></p>
    </div>

    <h2>My Catalog</h2>

    <?php if ($catalog->num_rows == 0): ?>
        <p class="empty-msg">No books in your catalog yet.</p>
    <?php else: ?>

    <table class="catalog-table">
        <tr>
            <th>Cover</th>
            <th>Title</th>
            <th>Status</th>
            <th>Change Status</th>
        </tr>

        <?php while ($c = $catalog->fetch_assoc()): ?>
        <tr>
            <td><img src="<?= $c['cover_image'] ?>" class="cover-img"></td>
            <td><?= $c['title'] ?></td>
            <td><span class="status-tag"><?= $c['status'] ?></span></td>

            <td>
                <form action="update_track.php" method="POST">
                    <input type="hidden" name="literatureid" value="<?= $c['literatureid'] ?>">

                    <select name="new_status" class="status-dropdown">
                        <option value="want_to_read">Want to Read</option>
                        <option value="reading">Reading</option>
                        <option value="completed">Completed</option>
                    </select>

                    <button type="submit" class="update-btn">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>

    <a href="index.php" class="back-btn">Go Back</a>

</div>

<footer>
    <p>© 2025 LiteratureHub — All rights reserved.</p>
</footer>

</body>
</html>

