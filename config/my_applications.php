
<?php
session_start();
require_once "database.php";

// Check student login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Fetch applications of the logged-in student
$stmt = $conn->prepare("
    SELECT
        applications.id,
        applications.status,
        applications.applied_at,
        internships.title,
        internships.company,
        internships.location,
        internships.stipend,
        internships.duration
    FROM applications
    INNER JOIN internships
        ON applications.internship_id = internships.id
    WHERE applications.user_id = ?
    ORDER BY applications.applied_at DESC
");

$stmt->execute([$_SESSION["user_id"]]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applications - InternConnect</title>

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

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            color: #142b4a;
        }

        .application-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .application-card h2 {
            color: #142b4a;
            margin-top: 0;
        }

        .details {
            color: #475569;
            line-height: 1.9;
        }

        .status {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 10px;
            color: #64748b;
            margin-top: 25px;
        }

        .browse-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>
</head>

<body>

<nav>
    <h2>InternConnect</h2>

    <div>
        <a href="student_dashboard.php">Dashboard</a>
        <a href="browse_internships.php">Internships</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <h1>My Applications</h1>

    <p>Track all your internship applications in one place.</p>

    <?php if (count($applications) > 0) { ?>

        <?php foreach ($applications as $application) { ?>

            <div class="application-card">

                <h2>
                    <?php echo htmlspecialchars($application["title"]); ?>
                </h2>

                <p class="details">

                    <strong>Company:</strong>
                    <?php echo htmlspecialchars($application["company"]); ?>
                    <br>

                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($application["location"] ?? "Not specified"); ?>
                    <br>

                    <strong>Stipend:</strong>
                    <?php echo htmlspecialchars($application["stipend"] ?? "Not specified"); ?>
                    <br>

                    <strong>Duration:</strong>
                    <?php echo htmlspecialchars($application["duration"] ?? "Not specified"); ?>
                    <br>

                    <strong>Applied On:</strong>
                    <?php echo htmlspecialchars($application["applied_at"]); ?>

                </p>

                <p>
                    <strong>Application Status:</strong>
                    <span class="status">
                        <?php echo htmlspecialchars($application["status"]); ?>
                    </span>
                </p>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">

            <h2>No Applications Yet!</h2>

            <p>You haven't applied for any internships yet.</p>

            <a href="browse_internships.php" class="browse-btn">
                Browse Internships
            </a>

        </div>

    <?php } ?>

</div>

</body>
</html>
