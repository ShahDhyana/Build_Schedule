```php id="90qu9t"
<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user'];

$sql = "SELECT * FROM activities 
        WHERE user_id='$user_id'
        ORDER BY date ASC";

$result = $conn->query($sql);

$dates = [];
$study = [];
$sleep = [];
$refresh = [];

$totalStudy = 0;
$totalSleep = 0;
$totalRefresh = 0;

while($row = $result->fetch_assoc()){

    $dates[] = $row['date'];
    $study[] = $row['study_hour'];
    $sleep[] = $row['sleep_hour'];
    $refresh[] = $row['refresh_hour'];

    $totalStudy += $row['study_hour'];
    $totalSleep += $row['sleep_hour'];
    $totalRefresh += $row['refresh_hour'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Activity Report</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#eef7ff;
}

.header{
    background:linear-gradient(90deg,#4facfe,#00c6ff);
    color:white;
    padding:20px;
    text-align:center;
    font-size:28px;
    font-weight:bold;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

.cards{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.card{
    flex:1;
    min-width:220px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    text-align:center;
}

.card h2{
    color:#0077b6;
    margin:0;
}

.card p{
    font-size:28px;
    font-weight:bold;
    color:#333;
}

.chart-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

.table-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#4facfe;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f9ff;
}

</style>

</head>

<body>

<div class="header">
📊 Professional Activity Report
</div>

<div class="container">

<div class="cards">

<div class="card">
<h2>📘 Study Hours</h2>
<p><?php echo $totalStudy; ?></p>
</div>

<div class="card">
<h2>😴 Sleep Hours</h2>
<p><?php echo $totalSleep; ?></p>
</div>

<div class="card">
<h2>🎮 Refresh Hours</h2>
<p><?php echo $totalRefresh; ?></p>
</div>

</div>

<div class="chart-box">

<canvas id="myChart"></canvas>

</div>

<div class="table-box">

<h2>📋 Activity Records</h2>

<table>

<tr>
<th>Date</th>
<th>Study</th>
<th>Sleep</th>
<th>Refresh</th>
<th>Total</th>
</tr>

<?php

$result2 = $conn->query($sql);

while($row = $result2->fetch_assoc()){

echo "<tr>

<td>".$row['date']."</td>

<td>".$row['study_hour']." hrs</td>

<td>".$row['sleep_hour']." hrs</td>

<td>".$row['refresh_hour']." hrs</td>

<td>".$row['total_hour']." hrs</td>

</tr>";
}
?>

</table>

</div>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

type: 'bar',

data: {

labels: <?php echo json_encode($dates); ?>,

datasets: [

{
label: 'Study',
data: <?php echo json_encode($study); ?>,
borderWidth: 1
},

{
label: 'Sleep',
data: <?php echo json_encode($sleep); ?>,
borderWidth: 1
},

{
label: 'Refresh',
data: <?php echo json_encode($refresh); ?>,
borderWidth: 1
}

]

},

options: {
responsive:true
}

});

</script>

</body>
</html>
```
