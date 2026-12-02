
<?php
session_start();

// Check whether user is logged in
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

// Fetch all applications with student, internship and resume details
$query = $conn->query("
    SELECT
        applications.id AS application_id,
        applications.status,
        applications.applied_at,
        users.name AS student_name,
        users.email AS student_email,
        users.phone AS student_phone,
        users.course AS student_course,
        internships.title AS internship_title,
        internships.company,
        resumes.file_path
    FROM applications
    INNER JOIN users
        ON applications.user_id = users.id
    INNER JOIN internships
        ON applications.internship_id = internships.id
    LEFT JOIN resumes
        ON applications.resume_id = resumes.id
    ORDER BY applications.applied_at DESC
");

$applications = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Applications | InternConnect</title>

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
            max-width: 1400px;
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
            min-width: 1100px;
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

        .resume-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .resume-link:hover {
            text-decoration: underline;
        }

        select {
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: white;
        }

        .update-btn {
            padding: 8px 12px;
            background: #102a56;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 6px;
        }

        .update-btn:hover {
            background: #1e40af;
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

        <h1>Manage Applications</h1>

        <p class="subtitle">
            View student applications and manage their application status.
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
                        <th>Internship</th>
                        <th>Company</th>
                        <th>Applied On</th>
                        <th>Resume</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($applications) > 0): ?>

                        <?php foreach ($applications as $application): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($application["application_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["student_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["student_email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["student_phone"] ?? "Not provided"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["student_course"] ?? "Not provided"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["internship_title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["company"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application["applied_at"]); ?>
                                </td>

                                <td>
                                    <?php if (!empty($application["file_path"])): ?>

                                        <a class="resume-link"
                                           href="<?php echo htmlspecialchars($application["file_path"]); ?>"
                                           target="_blank">
                                            View Resume
                                        </a>

                                    <?php else: ?>

                                        Not uploaded

                                    <?php endif; ?>
                                </td>

                                <td>

                                    <form action="update_application_status.php" method="POST">

                                        <input type="hidden"
                                               name="application_id"
                                               value="<?php echo htmlspecialchars($application["application_id"]); ?>">

                                        <select name="status" required>

                                            <option value="Pending"
                                                <?php echo $application["status"] === "Pending" ? "selected" : ""; ?>>
                                                Pending
                                            </option>

                                            <option value="Shortlisted"
                                                <?php echo $application["status"] === "Shortlisted" ? "selected" : ""; ?>>
                                                Shortlisted
                                            </option>

                                            <option value="Rejected"
                                                <?php echo $application["status"] === "Rejected" ? "selected" : ""; ?>>
                                                Rejected
                                            </option>

                                            <option value="Selected"
                                                <?php echo $application["status"] === "Selected" ? "selected" : ""; ?>>
                                                Selected
                                            </option>

                                        </select>

                                        <button type="submit" class="update-btn">
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="empty-message">
                                No applications received yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
