<?php
session_start();
include 'config/db.php';

	if(!isset($_SESSION['user']))
	{
		header("Location: login.php");
		exit();
	}
		$user_id = $_SESSION['user'];
		$name = $_SESSION['name'];
		$email = $_SESSION['email'];
		$sql = "SELECT * FROM activities WHERE user_id='$user_id' ORDER BY date DESC";
		$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body
{
    margin:0;
    font-family:Arial;
    background:#eaf6ff;
    transition:0.3s;
}

body.dark
{
    background:#111;
    color:white;
}

body.dark .card,
body.dark .topbar
{
    background:#1e1e1e;
    color:white;
}

body.dark .sidebar
{
    background:#000;
}

body.dark table
{
    background:#1e1e1e;
    color:white;
}

body.dark td
{
    color:white;
}

.sidebar
{
    position:fixed;
    left:0;
    top:0;
    width:220px;
    height:100%;
    background:linear-gradient(180deg,#4facfe,#00f2fe);
    padding-top:20px;
    transition:transform 0.35s ease;
    z-index:1000;
}

.sidebar.hide
{
    transform:translateX(-220px);
}

.sidebar h2
{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a
{
    display:block;
    padding:15px;
    color:white;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.sidebar a:hover
{
    background:rgba(0,0,0,0.1);
    padding-left:22px;
}

.main
{
    margin-left:220px;
    padding:20px;
    transition:margin 0.35s ease;
}

.main.full
{
    margin-left:0;
}

.topbar
{
    background:white;
    padding:15px 20px;
    border-radius:15px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.user-box
{
    background:linear-gradient(90deg,#4facfe,#00c6ff);
    color:white;
    padding:8px 15px;
    border-radius:20px;
    font-weight:bold;
}

.dark-btn, .menu-btn
{
    background:#333;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:10px;
    cursor:pointer;
    margin-right:10px;
    transition:0.3s;
}

.dark-btn:hover, .menu-btn:hover
{
    transform:scale(1.1);
}

.card
{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table
{
    width:100%;
    border-collapse:collapse;
    border:2px dashed gold;
    border-radius:10px;
    overflow:hidden;
}

th
{
    background:linear-gradient(90deg,#f7d774,#ffd700);
    color:#333;
    padding:12px;
    font-size:17px;
    border-bottom:2px dashed gold;
}

td
{
    padding:12px;
    text-align:center;
    font-size:16px;
}

tr:hover
{
    background:#f0faff;
}

.icon-btn
{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:38px;
    height:38px;
    border-radius:10px;
    color:white;
    text-decoration:none;
    font-size:16px;
    margin:2px;
    transition:0.3s;
}

.edit-btn{ background:#2ecc71; }
.delete-btn{ background:#e74c3c; }

.icon-btn:hover
{
    transform:scale(1.1);
}

.notes
{
    max-width:250px;
    word-wrap:break-word;
}

@media(max-width:768px)
{
    .main
    {
        margin-left:0;
    }

    .sidebar
    {
        transform:translateX(-220px);
    }

    .sidebar.show
    {
        transform:translateX(0);
    }

    .main.full
    {
        margin-left:0;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>📊 MENU</h2>
    <a href="dashboard.php">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="add.php">
        <i class="fa fa-plus"></i> Add Activity
    </a>

    <a href="report.php">
        <i class="fa fa-chart-column"></i> Reports
    </a>

    <a href="activities.php">
        <i class="fa fa-list"></i> View List
    </a>

    <a href="logout.php">
        <i class="fa fa-power-off"></i> Logout
    </a>
</div>

<div class="main">
<div class="topbar">

    <div>
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <button class="dark-btn" onclick="toggleDark()">🌙</button>
        <big style="color:gray;">Welcome back 👋</big>
    </div>

    <div class="user-box">
        👤 <?php echo $name; ?>
    </div>

</div>

<div class="card">

<h2>📊 Activity List</h2>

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
	<td class="notes">
	<?php echo $row['notes']; ?>
	</td>
	
<td>
	<a class="icon-btn edit-btn"
		href="edit.php?id=<?php echo $row['id']; ?>">
		<i class="fa fa-pen"></i>
	</a>

	<a class="icon-btn delete-btn"
		href="delete.php?id=<?php echo $row['id']; ?>"
		onclick="return confirm('Delete this record?')">
		<i class="fa fa-trash"></i>
	</a>
</td>
</tr>

<?php } ?>

</table>
</div>
</div>

<script>
function toggleDark()
{
    document.body.classList.toggle("dark");
}

function toggleSidebar()
{
    const sidebar = document.querySelector(".sidebar");

    if(window.innerWidth <= 768)
    {
        sidebar.classList.toggle("show");
    } 
    else 
    {
        sidebar.classList.toggle("hide");
        document.querySelector(".main").classList.toggle("full");
    }
}
</script>
</body>
</html>