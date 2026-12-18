<?php
include 'config/db.php';

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0)
	{
        $error = "Email already exists";
    }
	else
	{
        $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss",$name,$email,$password);
        if($stmt->execute())
		{
            header("Location: login.php");
            exit();
        }
		else
		{
            $error = "Registration Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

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

.register-box
{
    width:380px;
    background:rgba(255,255,255,0.95);
    padding:35px;
    border-radius:20px;
    border:3px solid gold;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
    text-align:center;
}

.register-box h2
{
    color:#0077b6;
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
    margin-top:15px;
    color:red;
    font-weight:bold;
}

.login-link
{
    margin-top:18px;
}

.login-link a
{
    text-decoration:none;
    color:#0077b6;
    font-weight:bold;
}

</style>
</head>
<body>
<div class="register-box">

<h2>🎓 Student Register</h2>
<form method="POST" autocomplete="off">

	<div class="input-box">
		<i class="fa fa-user"></i>
		<input type="text" name="name" placeholder="Enter Name" required>
	</div>

	<div class="input-box">
		<i class="fa fa-envelope"></i>
		<input type="email" name="email" placeholder="Enter Email" required>
	</div>

	<div class="input-box">
		<i class="fa fa-lock"></i>
		<input type="password" name="password" placeholder="Enter Password" required>
	</div>

	<button type="submit" name="register">
		Register
	</button>
</form>

<?php
	if(isset($error))
	{
		echo "<div class='error'>$error</div>";
	}
?>

	<div class="login-link">
		<a href="login.php">Login</a>
	</div>

</div>
</body>
</html>