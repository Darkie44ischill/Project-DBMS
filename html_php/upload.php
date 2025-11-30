<?php 
session_start(); 
if (!isset($_SESSION['userid'])) { 
	header("Location: login.html");
	exit; 
} 
include 'db.php'; ?>
 <!DOCTYPE html> 
<html> 
<head> 
<title>Upload Literature</title>
<link rel="stylesheet" href="upload_style.css">
</head>

<body>
<div class="contact-form">
<h2>Upload New Literature</h2>
<form action="upload_process.php" method="POST" enctype="multipart/form-data">
 <div class="form-group">
    <label>Author Name:</label>
    <input type="text" name="author" required>
	</div>

 <div class="form-group">
    <label>Title:</label>
    <input type="text" name="title" required>
	</div>
 <div class="form-group">
    <label>Summary:</label>
    <textarea name="summary" required></textarea>
	</div>
 <div class="form-group">
    <label>Upload PDF:</label>
    <input type="file" name="pdf_file" accept="application/pdf" required>
	</div>
 <div class="form-group">
    <label>Upload Cover Image:</label>
    <input type="file" name="cover_image" accept="image/*" required>
	<div>
 <div class="form-group genre-container">
    <label>Genres:</label>
    <?php
    $g = $conn->query("SELECT * FROM genre");
    while ($row = $g->fetch_assoc()) {
        echo "
        <label class='genre-item'>
            <input type='checkbox' name='genres[]' value='{$row['genreid']}'>
            {$row['genrename']}
	</label><br>";
       }
     ?>
  </div>
    <button type="submit">Upload</button>
</form>
</div>
</body>
</html>
