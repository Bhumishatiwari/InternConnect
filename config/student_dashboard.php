
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only students can access this dashboard
if ($_SESSION["role"] !== "student") {
    header("Location: admin_dashboard.php");
    exit();
}

require_once "database.php";

$user_id = $_SESSION["user_id"];
$name = htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8");

// Count total internships
$internshipQuery = $conn->query("SELECT COUNT(*) FROM internships");
$totalInternships = $internshipQuery->fetchColumn();

// Count applications submitted by this student
$applicationQuery = $conn->prepare(
    "SELECT COUNT(*) FROM applications WHERE user_id = ?"
);
$applicationQuery->execute([$user_id]);
$totalApplications = $applicationQuery->fetchColumn();

// Count pending applications
$pendingQuery = $conn->prepare(
    "SELECT COUNT(*) FROM applications WHERE user_id = ? AND status = 'Pending'"
);
$pendingQuery->execute([$user_id]);
$pendingApplications = $pendingQuery->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - InternConnect</title>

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
            padding: 50px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .welcome h1 {
            color: #142b4a;
        }

        /* Statistics section */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        .stat-card h3 {
            color: #64748b;
            font-size: 15px;
            margin-top: 0;
        }

        .stat-card h2 {
            color: #142b4a;
            font-size: 32px;
            margin-bottom: 0;
        }

        .stat-card:nth-child(2) {
            border-left-color: #16a34a;
        }

        .stat-card:nth-child(3) {
            border-left-color: #f59e0b;
        }

        /* Dashboard navigation cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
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

        .card a:hover {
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
    <h2>InternConnect</h2>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo $name; ?>!</h1>
        <p>Your internship journey starts here.</p>
    </div>

    <!-- Dashboard Statistics -->
    <div class="stats">

        <div class="stat-card">
            <h3>Available Internships</h3>
            <h2><?php echo $totalInternships; ?></h2>
        </div>

        <div class="stat-card">
            <h3>My Applications</h3>
            <h2><?php echo $totalApplications; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Pending Applications</h3>
            <h2><?php echo $pendingApplications; ?></h2>
        </div>

    </div>

    <!-- Dashboard Navigation Cards -->
    <div class="cards">

        <div class="card">
            <h3>Browse Internships</h3>
            <p>Explore internship opportunities matching your interests.</p>
            <a href="browse_internships.php">Explore Now</a>
        </div>

        <div class="card">
            <h3>My Applications</h3>
            <p>Track the status of your internship applications.</p>
            <a href="my_applications.php">View Applications</a>
        </div>

        <div class="card">
            <h3>My Profile</h3>
            <p>Manage your personal and academic information.</p>
            <a href="my_profile.php">View Profile</a>
        </div>

        <div class="card">
            <h3>My Resume</h3>
            <p>Upload, view and update your resume for internship opportunities.</p>
            <a href="my_resume.php">Manage Resume</a>
        </div>

    </div>

</div>

</body>
</html>


