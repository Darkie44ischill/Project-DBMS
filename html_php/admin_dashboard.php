<?php
session_start();
include 'db.php';

// Prevent non-admins
if (!isset($_SESSION['adminid'])) {
    header("Location: admin_login.html");
    exit;
}

// Fetch all unapproved users
$sql_users = "SELECT userid, username, email, signupdate FROM users WHERE isapproved = 0";
$result_users = $conn->query($sql_users);

// Fetch all unapproved books
$sql_books = "SELECT literatureid, title, author, summary, filepath, cover_image, uploaddate 
              FROM literature 
              WHERE isapproved = 0";
$result_books = $conn->query($sql_books);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-body">

<h1 class="admin-title">Admin Dashboard</h1>

<!-- USER APPROVALS -->
<div class="admin-section">
    <h2 class="section-title">Pending User Approvals</h2>

    <?php if ($result_users->num_rows > 0): ?>
    <table class="admin-table">
        <tr>
            <th>UserID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Signup Date</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result_users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['userid'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['signupdate'] ?></td>
            <td>
                <a href="approve_user.php?userid=<?= $row['userid'] ?>" class="approve-btn">Approve</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php else: ?>
    <p class="empty-msg">No pending user approvals.</p>
    <?php endif; ?>
</div>


<!-- LITERATURE APPROVALS -->
<div class="admin-section">
    <h2 class="section-title">Pending Literature Approvals</h2>

    <?php if ($result_books->num_rows > 0): ?>
    <table class="admin-table">
        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Summary</th>
            <th>Cover</th>
            <th>View PDF</th>
            <th>Upload Date</th>
            <th>Action</th>
        </tr>

        <?php while($b = $result_books->fetch_assoc()): ?>
        <tr>
            <td><?= $b['literatureid'] ?></td>
            <td><?= $b['title'] ?></td>
            <td><?= $b['author'] ?></td>
            <td><?= substr($b['summary'], 0, 50) ?>...</td>
            <td><img src="<?= $b['cover_image'] ?>" class="cover-thumb"></td>
            <td><a href="<?= $b['filepath'] ?>" target="_blank" class="pdf-link">Open PDF</a></td>
            <td><?= $b['uploaddate'] ?></td>
            <td>
                <a href="approve_book.php?book_id=<?= $b['literatureid'] ?>" class="approve-btn">
                    Approve
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php else: ?>
    <p class="empty-msg">No pending literature approvals.</p>
    <?php endif; ?>
</div>

</body>
</html>

