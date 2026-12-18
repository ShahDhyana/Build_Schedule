<?php
session_start();
include 'config/db.php';

if(isset($_SESSION['user']))
{
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login']))
{

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0)
	{

        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
		{

            $_SESSION['user'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];

            header("Location: dashboard.php");
            exit();
        } 
		else 
		{
            $error = "Invalid Password";
        }
    } 
	else 
	{
        $error = "Email Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body
{
    margin:0;
    padding:0;
    font-family:Arial, sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#dff6ff,#bdefff,#eef9ff);
}

.login-box
{
    width:380px;
    background:rgba(255,255,255,0.96);
    padding:35px;
    border-radius:20px;
    border:3px solid gold;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
    text-align:center;
}

.login-box h2
{
    color:#0077b6;
    margin-bottom:10px;
}

.login-box p
{
    color:#555;
    margin-bottom:25px;
}

.input-box
{
    position:relative;
    margin-bottom:20px;
}

.input-box i
{
    position:absolute;
    left:15px;
    top:14px;
    color:#4facfe;
}

.input-box input
{
    width:100%;
    padding:12px 12px 12px 45px;
    border-radius:12px;
    border:1px solid #bde0fe;
    background:#f4fbff;
    font-size:15px;
    box-sizing:border-box;
}

.input-box input:focus
{
    outline:none;
    border-color:#4facfe;
    box-shadow:0 0 8px rgba(79,172,254,0.4);
}

button
{

    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#4facfe,#00c6ff);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover
{
    transform:scale(1.03);
}

.error
{
    color:red;
    margin-top:15px;
    font-weight:bold;
}

.register-link
{
    margin-top:20px;
}

.register-link a
{
    color:#0077b6;
    text-decoration:none;
    font-weight:bold;
}

</style>
</head>
<body>

<div class="login-box">
<h2>🎓 Student Login</h2>

<p>Welcome Back 👋</p>

<form method="POST">
<div class="input-box">
	<i class="fa fa-envelope"></i>
	<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="input-box">
	<i class="fa fa-lock"></i>
	<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button type="submit" name="login"> Login </button>

</form>

<?php
	if(isset($error))
	{
		echo "<div class='error'>$error</div>";
	}
?>

<div class="register-link">
Don't have account?
<a href="register.php">Register</a>
</div>

</div>
</body>
</html>