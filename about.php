
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>About Us - Crime Reporting System</title>
    <style>
        body {
			font-family: Arial, sans-serif; 
			background: #f4f6f8;
			margin: 0; 
			padding: 0;
			}
        header {
			background: #1a237e;
			color: white; 
			padding: 15px; 
			text-align: center;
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
        .container {
			max-width: 900px;
			margin: 30px auto;
			padding: 20px;
			background: white;
			box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
			border-radius: 8px;
			}
        h2 { 
		color: #1a237e; 
		text-align: center;
		margin-bottom: 20px; 
		}
        p { 
		line-height: 1.8; 
		font-size: 16px; 
		color: #333; 
		}
        footer { 
		margin-top: 90px; 
		background: #1a237e;
		color: white; 
		text-align: center;
		padding: 10px; 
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

<div class="container">
    <h2>About Our System</h2>
    <p>
        The <b>Crime Reporting System</b> is a web-based platform designed to help citizens report crimes online 
        without visiting the police station physically. This system ensures transparency, faster complaint processing, 
        and better communication between the public and law enforcement authorities.
    </p>
    <p>
        Key features include:
        <ul>
            <li> Citizens can report crimes online.</li>
            <li> Admin (Police/Authority) can view, update, and manage reports.</li>
            <li> Secure login system for Admins.</li>
            <li> Citizens can track the status of their complaint.</li>
        </ul>
    </p>
    <p>
        Our mission is to make crime reporting simple, accessible, and efficient for everyone.  
        With this system, people can feel safe knowing their reports are directly reaching the authorities.
    </p>
</div>

<footer>
    &copy; 2025 Crime Reporting System | Designed for Public Safety<br>
		Create by SuMay Group.
</footer>

</body>
</html>
