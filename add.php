<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['save']))
{
    $date = $_POST['date'];
    $sleep_hour = $_POST['sleep_hour'];
    $study_hour = $_POST['study_hour'];
    $refresh_hour = $_POST['refresh_hour'];
    $notes = $_POST['notes'];
    $total = $sleep_hour + $study_hour + $refresh_hour;
    $user_id = $_SESSION['user'];
    $sql = "INSERT INTO activities 
    (user_id, date, sleep_hour, study_hour, refresh_hour, total_hour, notes) 
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param
	(
        "isiiiis",
        $user_id,
        $date,
        $sleep_hour,
        $study_hour,
        $refresh_hour,
        $total,
        $notes
    );
	
    if($stmt->execute())
	{
        header("Location: dashboard.php");
        exit();
    } 
	else 
	{
        $error = "Failed to save activity";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Activity</title>

<style>
body
{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#dbefff,#f4fbff);
}

.container
{
    width:420px;
    margin:auto;
    margin-top:50px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

h2
{
    text-align:center;
    color:#0077b6;
    margin-bottom:20px;
}

label
{
    font-weight:bold;
    color:#333;
}

input,textarea
{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #bde0fe;
    border-radius:10px;
    background:#f8fcff;
    font-size:15px;
    box-sizing:border-box;
}

input:focus,
textarea:focus
{
    outline:none;
    border-color:#4facfe;
    box-shadow:0 0 8px rgba(79,172,254,0.4);
}

button
{
    width:100%;
    padding:12px;
    background: linear-gradient(90deg,#4facfe,#00c6ff);
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover
{
    transform:scale(1.02);
    background: linear-gradient(90deg,#00c6ff,#4facfe);
}

textarea
{
    resize:none;
    height:100px;
}
</style>
</head>
<body>
<div class="container">
<h2>➕ Add Daily Activity</h2>

<form method="POST">

	<label>Date</label>
	<input type="date" name="date" required>

	<label>Sleep Hours</label>
	<input type="number" name="sleep_hour" required>

	<label>Study Hours</label>
	<input type="number" name="study_hour" required>

	<label>Refreshment Hours</label>
	<input type="number" name="refresh_hour" required>

	<label>Notes</label>
	<textarea name="notes"></textarea>

	<button name="save">Save Activity</button>

</form>

<?php
if(isset($error))
{
    echo "<p style='color:red;'>$error</p>";
}
?>

</div>
</body>
</html>