<?php
session_start();


if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: view.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    
    $adminUser = "admin";
    $adminPass = "12345";

    if ($username === $adminUser && $password === $adminPass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: view.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
			font-family: Arial, sans-serif;
			background: #f4f6f8; 
			}
		header { 
		background: #1a237e;
		color: white; 
		padding: 15px 0; 
		text-align: center;
		}
        .login-box {
			max-width: 300px; 
			margin: 100px auto;
			padding: 20px;
			background: white;
			box-shadow: 0px 4px 8px rgba(0,0,0,0.1); 
			}
        h2 { 
		text-align: center; 
		color: #1a237e;
		}
        input { 
		width: 100%;
		padding: 10px; 
		margin: 10px 0;
		}
		nav {
			background: #3949ab;
			padding: 10px; 
			text-align: center;
			}
        nav a { 
		color: white;
		text-decoration: none;
		margin: 0 15px;
		font-weight: bold;
		}
        nav a:hover {
			text-decoration: underline;
			}
        button {
			width: 100%;
			padding: 10px; 
			background: #3949ab;
			color: white;
			border: none;
			cursor: pointer; 
			}
        button:hover {
			background: #303f9f;
			}
        .error {
			color: red; 
			text-align: center;
			}
		footer { 
		background: #1a237e;
		color: white; 
		text-align: center;
		padding: 50px; 
		margin-top: 30px; 
		}
    </style>
</head>
<body>
<header>
    <h1>Crime Reporting System</h1>
</header>
	<nav>
        <a href="Home.php">Home</a>
		<a href="about.php">About</a>
        <a href="reportcrime.php">Report Crime</a>
        <a href="Admin_login.php">Admin Login</a>
		<a href="view.php">View Reports</a>
		
		
    </nav>
	
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
	
<footer>
        &copy; 2025 Crime Reporting System | Designed for Public Safety<br>
		Create by SuMay Group.
    </footer>
</body>
</html>
