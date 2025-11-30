<?php
session_start();
include 'db.php';

if (!isset($_SESSION['userid'])) {
    echo "You must be logged in.";
    exit;
}

$userid = $_SESSION['userid'];
$title = $_POST['title'];
$author = $_POST['author'];        // NEW
$summary = $_POST['summary'];
$upload_date = date('Y-m-d');

/* ----- REAL FOLDER PATHS ----- */
$real_pdf_dir = "/opt/lampp/htdocs/literature/uploads/literature/";
$real_cover_dir = "/opt/lampp/htdocs/literature/uploads/covers/";

/* ----- WEB ACCESSIBLE PATHS (saved to DB) ----- */
$web_pdf_dir = "/literature/uploads/literature/";
$web_cover_dir = "/literature/uploads/covers/";

/* Create folders if missing */
if (!is_dir($real_pdf_dir)) mkdir($real_pdf_dir, 0777, true);
if (!is_dir($real_cover_dir)) mkdir($real_cover_dir, 0777, true);

/* FILE NAMES */
$pdf_name = basename($_FILES['pdf_file']['name']);
$cover_name = basename($_FILES['cover_image']['name']);

/* Full paths on system */
$pdf_full_path = $real_pdf_dir . $pdf_name;
$cover_full_path = $real_cover_dir . $cover_name;

/* Web paths to save in DB */
$pdf_web_path = $web_pdf_dir . $pdf_name;
$cover_web_path = $web_cover_dir . $cover_name;

/* Move uploaded files */
move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_full_path);
move_uploaded_file($_FILES['cover_image']['tmp_name'], $cover_full_path);

/* Insert into DB */
$sql = "INSERT INTO literature (authorid, author, title, summary, uploaddate, filepath, cover_image, isapproved)
        VALUES (?, ?, ?, ?, ?, ?, ?, 0)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issssss", $userid, $author, $title, $summary, $upload_date, $pdf_web_path, $cover_web_path);
$stmt->execute();

$lit_id = $stmt->insert_id;

/* Insert genres */
if (!empty($_POST['genres'])) {
    foreach ($_POST['genres'] as $g) {
        $conn->query("INSERT INTO literaturegenre (literatureid, genreid) VALUES ($lit_id, $g)");
    }
}

echo "Upload successful. Awaiting admin approval.";
?>

