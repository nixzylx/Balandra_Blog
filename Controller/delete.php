<?php
include("../Uploads/database.php");
$id = $_GET['id'];
$conn->query("DELETE FROM blog_posts WHERE id=$id");
header("Location: index.php");
?>
