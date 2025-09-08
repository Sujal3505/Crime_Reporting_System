<?php
$conn = new mysqli("localhost", "root", "", "crime_db");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}


$conn->query("
CREATE TABLE IF NOT EXISTS crime_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complain_number VARCHAR(20) UNIQUE,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    location VARCHAR(255),
    category VARCHAR(100),
    description TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';

    
    $complain_number = 'CMP-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

    $stmt = $conn->prepare("INSERT INTO crime_reports (complain_number, name, email, phone, location, category, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $complain_number, $name, $email, $phone, $location, $category, $description);

    if ($stmt->execute()) {
        echo "<p style='color:green; text-align:center;'>Crime Report Submitted Successfully! Complain Number: <strong>$complain_number</strong></p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report a Crime</title>
<style>

* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, sans-serif; }


body { background-color:#f1f5f9; color:#1f2937; }


header {
    background: #1e3a8a; color:white;
    padding: 20px; text-align:center;
    font-size:28px; font-weight:bold; letter-spacing:1px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
}

nav {
    background: #3b82f6; display:flex;
    justify-content:center; flex-wrap:wrap;
    padding:12px 0; box-shadow:0 2px 5px rgba(0,0,0,0.1);
}
nav a {
    color:white; text-decoration:none;
    margin:0 20px; font-weight:600; font-size:16px;
    padding-bottom:4px; transition:0.3s;
}
nav a:hover { color:#10b981; border-bottom:2px solid #10b981; }


.container {
    max-width:700px; margin:30px auto; padding:20px;
    background:#ffffff; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);
}


form label { font-weight:600; margin-top:10px; display:block; }
form input, form textarea, form select {
    width:100%; padding:10px; margin-top:5px; margin-bottom:15px;
    border-radius:6px; border:1px solid #cbd5e1; font-size:15px;
}
form button {
    background-color:#10b981; color:white; padding:12px; border:none;
    border-radius:6px; width:100%; font-size:16px; font-weight:600; cursor:pointer;
    transition: background 0.3s;
}
form button:hover { background-color:#059669; }


footer {
    background-color:#1e3a8a; color:white; text-align:center;
    padding:15px; margin-top:30px; font-size:14px;
}
footer span { color:#10b981; font-weight:bold; }


@media screen and (max-width:768px){
    nav { flex-direction:column; }
    nav a { margin:10px 0; }
}
</style>
</head>
<body>

<header>
    Crime Reporting System
</header>

<nav>
    <a href="Home.php">Home</a>
    <a href="about.php">About</a>
    <a href="reportcrime.php">Report Crime</a>
    <a href="Admin_login.php">Admin Login</a>
    <a href="view.php">View Reports</a>
</nav>

<div class="container">
<h2>Report a Crime</h2>
<form method="POST">
    <label>Your Name (Optional)</label>
    <input type="text" name="name">

    <label>Email (Optional)</label>
    <input type="email" name="email">

    <label>Phone Number (Optional)</label>
    <input type="text" name="phone">

    <label>Location of Crime *</label>
    <input type="text" name="location" required placeholder="Enter location">

    <label>Category *</label>
    <select name="category" required>
        <option value="">-- Select --</option>
        <option value="Theft">Theft</option>
        <option value="Assault">Assault</option>
        <option value="Fraud">Fraud</option>
        <option value="Harassment">Harassment</option>
        <option value="Other">Other</option>
    </select>

    <label>Description *</label>
    <textarea name="description" rows="5" required></textarea>

    <button type="submit">Submit Report</button>
</form>
</div>

<footer>
    &copy; 2025 Crime Reporting System | Designed for Public Safety<br>
    Create by <span>SuMay Group</span>
</footer>

</body>
</html>
