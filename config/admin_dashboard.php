
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== "admin") {
    header("Location: student_dashboard.php");
    exit();
}

require_once "database.php";

// Count total internships
$internshipQuery = $conn->query("SELECT COUNT(*) FROM internships");
$totalInternships = $internshipQuery->fetchColumn();

// Count registered students
$studentQuery = $conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'student'"
);
$totalStudents = $studentQuery->fetchColumn();

// Count total applications
$applicationQuery = $conn->query("SELECT COUNT(*) FROM applications");
$totalApplications = $applicationQuery->fetchColumn();

// Count pending applications
$pendingQuery = $conn->query(
    "SELECT COUNT(*) FROM applications WHERE status = 'Pending'"
);
$pendingApplications = $pendingQuery->fetchColumn();

$adminName = htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - InternConnect</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
        }

        nav {
            background: #142b4a;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            margin: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            background: #2563eb;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .container {
            padding: 40px 50px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .welcome h1 {
            color: #142b4a;
            margin-top: 0;
        }

        .welcome p {
            color: #64748b;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 5px solid #2563eb;
        }

        .stat-card:nth-child(2) {
            border-left-color: #16a34a;
        }

        .stat-card:nth-child(3) {
            border-left-color: #9333ea;
        }

        .stat-card:nth-child(4) {
            border-left-color: #f59e0b;
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .stat-card h2 {
            color: #142b4a;
            font-size: 32px;
            margin-bottom: 0;
        }

        .section-title {
            color: #142b4a;
            margin-top: 40px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #142b4a;
        }

        .card p {
            color: #64748b;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .card a:hover, nav a:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            nav {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>InternConnect | Admin</h2>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo $adminName; ?>!</h1>
        <p>Manage your internship portal from one place.</p>
    </div>

    <!-- Admin Statistics -->
    <div class="stats">

        <div class="stat-card">
            <h3>Total Internships</h3>
            <h2><?php echo $totalInternships; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Registered Students</h3>
            <h2><?php echo $totalStudents; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Total Applications</h3>
            <h2><?php echo $totalApplications; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Pending Applications</h3>
            <h2><?php echo $pendingApplications; ?></h2>
        </div>

    </div>

    <h2 class="section-title">Management Options</h2>

    <div class="cards">

        <div class="card">
            <h3>Manage Internships</h3>
            <p>Add, update and delete internship opportunities.</p>
            <a href="manage_internships.php">Manage Now</a>
        </div>

        <div class="card">
            <h3>Manage Applications</h3>
            <p>View student applications and update their status.</p>
            <a href="manage_applications.php">View Applications</a>
        </div>

        <div class="card">
            <h3>Manage Students</h3>
            <p>View all registered student information.</p>
            <a href="manage_students.php">View Students</a>
        </div>

        <div class="card">
            <h3>Manage Categories</h3>
            <p>Manage internship categories.</p>
            <a href="manage_categories.php">Manage Categories</a>
        </div>

    </div>

</div>

</body>
</html>
