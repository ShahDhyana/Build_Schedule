<?php include 'theme.php'; ?>
<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user'];

$sql = "SELECT * FROM activities WHERE user_id='$user_id' ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Activities</title>

<?php include 'theme.php'; ?>

</head>
<body>

<div class="header">📋 Activities</div>

<div class="container">

<div class="card">

<a href="dashboard.php" class="btn blue">⬅ Back</a>

<table>

<tr>
<th>Date</th>
<th>Sleep</th>
<th>Study</th>
<th>Refresh</th>
<th>Total</th>
<th>Notes</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['sleep_hour']; ?></td>
<td><?php echo $row['study_hour']; ?></td>
<td><?php echo $row['refresh_hour']; ?></td>
<td><?php echo $row['total_hour']; ?></td>
<td><?php echo $row['notes']; ?></td>

<td>
<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn green">Edit</a>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn red" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>