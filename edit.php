<?php include 'theme.php'; ?>

<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM activities WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $sleep = $_POST['sleep_hour'];
    $study = $_POST['study_hour'];
    $refresh = $_POST['refresh_hour'];
    $notes = $_POST['notes'];

    $total = $sleep + $study + $refresh;

    $conn->query("UPDATE activities SET 
    sleep_hour='$sleep',
    study_hour='$study',
    refresh_hour='$refresh',
    total_hour='$total',
    notes='$notes'
    WHERE id='$id'");

    header("Location: activities.php");
    exit();
}
?>



<!DOCTYPE html>
<html>
<head>
<title>Edit</title>

<?php include 'theme.php'; ?>

</head>
<body>

<div class="header">✏️ Edit Activity  </div>

<div class="container">

<div class="card">

<form method="POST">

	<input type="number" name="sleep_hour" value="<?php echo $row['sleep_hour']; ?>"
	<br><br>
	<input type="number" name="study_hour" value="<?php echo $row['study_hour']; ?>"><br><br>
	<input type="number" name="refresh_hour" value="<?php echo $row['refresh_hour']; ?>"
	<br><br>

	<textarea 
		name="notes"><?php echo $row['notes']; ?>
	</textarea><br><br>

<button class="btn blue" name="update"> Update </button>

</form>
</div>
</div>
</body>
</html>