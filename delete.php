<?php include 'theme.php'; ?>
<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM activities WHERE id='$id'");

header("Location: activities.php");
exit();
?>