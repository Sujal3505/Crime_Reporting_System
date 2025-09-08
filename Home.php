<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crime Reporting System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }
        header {
            background: #1a237e;
            color: white;
            padding: 15px 0;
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
		img{
			padding-top:25px;
		}
        
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }
        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background: white;
            width: 300px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            color: #1a237e;
        }
        footer {
            background: #1a237e;
            color: white;
            text-align: center;
            padding: 10px;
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
	<center>
	<img src="image\image.jpg" alt="Crime report" height="450px" width="700px">
	</center>
   

    <div class="container">
        <h2 style="text-align:center; color:#1a237e;">Our Services</h2>
        <div class="cards">
            <div class="card">
                <h3>Report a Crime</h3>
                <p>Quickly submit a crime report online. Provide details and location for faster response.</p>
            </div>
            <div class="card">
                <h3>Track Reports</h3>
                <p>Check the status of your submitted reports securely.</p>
            </div>
            <div class="card">
                <h3>Anonymous Reporting</h3>
                <p>Report crimes without revealing your identity for your safety.</p>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2025 Crime Reporting System | Designed for Public Safety<br>
		Create by SuMay Group.
    </footer>

</body>
</html>
