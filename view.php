<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

$host = "localhost";
$user = "root"; 
$pass = "";     
$dbname = "crime_db";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die(" Database Connection Failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);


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


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_report'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $location = $conn->real_escape_string($_POST['location']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);

   
    $complain_number = 'CMP-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

    $conn->query("INSERT INTO crime_reports (complain_number,name,email,phone,location,category,description) 
                  VALUES ('$complain_number','$name','$email','$phone','$location','$category','$description')");
    header("Location: view.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE crime_reports SET status='$status' WHERE id=$update_id");
    header("Location: view.php");
    exit();
}


$sql = "SELECT * FROM crime_reports ORDER BY created_at DESC";
$result = $conn->query($sql);

$totalReports = $conn->query("SELECT COUNT(*) as c FROM crime_reports")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM crime_reports WHERE status='Pending'")->fetch_assoc()['c'];
$inProgress = $conn->query("SELECT COUNT(*) as c FROM crime_reports WHERE status='In Progress'")->fetch_assoc()['c'];
$completed = $conn->query("SELECT COUNT(*) as c FROM crime_reports WHERE status='Completed'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Crime Reports</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 0; margin: 0; }
        header { background: #1a237e; color: white; padding: 15px; text-align: center; }
        nav { background: #3949ab; padding: 10px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        h1 { text-align: center; color: #1a237e; margin-top: 20px; }

        .dashboard { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); text-align: center; }
        .card h2 { margin: 0; font-size: 28px; color: #1a237e; }
        .card p { margin: 10px 0 0; font-weight: bold; color: #555; }

        .charts { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 20px; }
        .chart-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); }

        table { width: 95%; margin: 20px auto; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #3949ab; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }

        
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background: #3949ab; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1a237e; }
    </style>
</head>
<body>
<header>
    <h2>Crime Reporting System - Admin Dashboard</h2>
</header>

<nav>
    <a href="Home.php">Home</a>
    <a href="about.php">About</a>
    <a href="reportcrime.php">Report Crime</a>
    <a href="view.php">Dashboard</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h1>📊 Dashboard Overview</h1>

<div class="dashboard">
    <div class="card"><h2><?= $totalReports ?></h2><p>Total Reports</p></div>
    <div class="card"><h2><?= $pending ?></h2><p>Pending</p></div>
    <div class="card"><h2><?= $inProgress ?></h2><p>In Progress</p></div>
    <div class="card"><h2><?= $completed ?></h2><p>Completed</p></div>
</div>

<div class="charts">
    <div class="chart-box">
        <h3>Status Distribution (Pie Chart)</h3>
        <canvas id="pieChart"></canvas>
    </div>
    <div class="chart-box">
        <h3>Status Distribution (Bar Chart)</h3>
        <canvas id="barChart"></canvas>
    </div>
</div>



<?php if ($result && $result->num_rows > 0): ?>
<table>
    <tr>
        <th>ID</th>
        <th>Complain Number</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Location</th>
        <th>Category</th>
        <th>Description</th>
        <th>Status</th>
        <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['complain_number'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['location']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
        <td>
            <form method="post" action="view.php">
                <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                <select name="status" onchange="this.form.submit()">
                    <option value="Pending" <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
                    <option value="In Progress" <?= $row['status']=="In Progress"?"selected":"" ?>>In Progress</option>
                    <option value="Completed" <?= $row['status']=="Completed"?"selected":"" ?>>Completed</option>
                </select>
            </form>
        </td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
<p style="text-align:center; color:red;">No crime reports found.</p>
<?php endif; ?>

<script>
    const ctxPie = document.getElementById('pieChart').getContext('2d');
    const ctxBar = document.getElementById('barChart').getContext('2d');

    const data = {
        labels: ['Pending', 'In Progress', 'Completed'],
        datasets: [{
            data: [<?= $pending ?>, <?= $inProgress ?>, <?= $completed ?>],
            backgroundColor: ['#ff9800', '#2196f3', '#4caf50']
        }]
    };

    new Chart(ctxPie, { type: 'pie', data: data });
    new Chart(ctxBar, { type: 'bar', data: data });
</script>

</body>
</html>
<?php $conn->close(); ?>
