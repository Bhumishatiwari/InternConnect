
<?php
session_start();

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only admin can access this page
if ($_SESSION["role"] !== "admin") {
    header("Location: student_dashboard.php");
    exit();
}

require_once "database.php";

// Fetch all students and their application counts
$query = $conn->query("
    SELECT
        users.id,
        users.name,
        users.email,
        users.phone,
        users.course,
        users.created_at,
        COUNT(applications.id) AS total_applications
    FROM users
    LEFT JOIN applications
        ON users.id = applications.user_id
    WHERE users.role = 'student'
    GROUP BY
        users.id,
        users.name,
        users.email,
        users.phone,
        users.course,
        users.created_at
    ORDER BY users.id ASC
");

$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Students | InternConnect</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            color: #1e293b;
        }

        .navbar {
            background: #102a56;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 35px auto;
        }

        h1 {
            color: #102a56;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #eaf1fb;
            color: #102a56;
        }

        tr:hover {
            background: #f8fafc;
        }

        .count {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>InternConnect | Admin</h2>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">

        <h1>Manage Students</h1>

        <p class="subtitle">
            View registered students and their internship application activity.
        </p>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Applications</th>
                        <th>Registered On</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($student["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["phone"] ?? "Not provided"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["course"] ?? "Not provided"); ?>
                                </td>

                                <td>
                                    <span class="count">
                                        <?php echo htmlspecialchars($student["total_applications"]); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["created_at"]); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-message">
                                No students registered yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>
