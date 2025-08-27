<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "DELETE FROM posts WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Post deleted successfully!'); window.location='index.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
