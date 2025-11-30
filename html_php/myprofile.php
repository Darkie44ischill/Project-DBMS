<h2>My Catalog</h2>

<h3>Want to Read</h3>
<?php
$wq = "SELECT literature.title, literature.cover_image 
       FROM tracks 
       JOIN literature ON tracks.literatureid = literature.literatureid
       WHERE tracks.userid = ? AND tracks.status = 'want_to_read'";
$stmt = $conn->prepare($wq);
$stmt->bind_param("i", $userid);
$stmt->execute();
$want = $stmt->get_result();
if ($want->num_rows == 0) echo "No books here.";
else {
    while ($row = $want->fetch_assoc()) {
        echo "<img src='{$row['cover_image']}' width='100'><br>";
        echo $row['title'] . "<br><br>";
    }
}
?>

<h3>Reading</h3>
<?php
$wq = "SELECT literature.title, literature.cover_image 
       FROM tracks 
       JOIN literature ON tracks.literatureid = literature.literatureid
       WHERE tracks.userid = ? AND tracks.status = 'reading'";
$stmt = $conn->prepare($wq);
$stmt->bind_param("i", $userid);
$stmt->execute();
$reading = $stmt->get_result();
if ($reading->num_rows == 0) echo "No books here.";
else {
    while ($row = $reading->fetch_assoc()) {
        echo "<img src='{$row['cover_image']}' width='100'><br>";
        echo $row['title'] . "<br><br>";
    }
}
?>

<h3>Completed</h3>
<?php
$wq = "SELECT literature.title, literature.cover_image 
       FROM tracks 
       JOIN literature ON tracks.literatureid = literature.literatureid
       WHERE tracks.userid = ? AND tracks.status = 'completed'";
$stmt = $conn->prepare($wq);
$stmt->bind_param("i", $userid);
$stmt->execute();
$completed = $stmt->get_result();
if ($completed->num_rows == 0) echo "No books here.";
else {
    while ($row = $completed->fetch_assoc()) {
        echo "<img src='{$row['cover_image']}' width='100'><br>";
        echo $row['title'] . "<br><br>";
    }
}
?>

