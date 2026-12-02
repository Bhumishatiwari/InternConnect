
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

// Fetch all internships in ascending ID order
$query = $conn->query("
    SELECT internships.*, categories.category_name
    FROM internships
    LEFT JOIN categories
    ON internships.category_id = categories.id
    ORDER BY internships.id ASC
");

$internships = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Internships - InternConnect</title>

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
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h1 {
            color: #142b4a;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .table-container {
            background: white;
            margin-top: 25px;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #142b4a;
            color: white;
        }

        td {
            color: #475569;
        }

        .edit-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete-btn {
    background: #dc2626;
    color: white;
    padding: 7px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.delete-btn:hover {
    background: #b91c1c;
}

        .edit-btn:hover {
            background: #1d4ed8;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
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
    <a href="admin_dashboard.php">Back to Dashboard</a>
</nav>

<div class="container">

    <div class="header">
        <h1>Manage Internships</h1>

        <a href="add_internship.php" class="add-btn">
            + Add New Internship
        </a>
    </div>

    <div class="table-container">

    <?php if (isset($_GET["delete"])): ?>

    <?php if ($_GET["delete"] === "success"): ?>
        <p style="background:#dcfce7; color:#166534; padding:12px; border-radius:6px;">
            Internship deleted successfully!
        </p>

    <?php elseif ($_GET["delete"] === "blocked"): ?>
        <p style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:6px;">
            This internship cannot be deleted because students have already applied for it.
        </p>

    <?php elseif ($_GET["delete"] === "notfound"): ?>
        <p style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:6px;">
            Internship not found.
        </p>
    <?php endif; ?>

<?php endif; ?>

        <table>

            <tr>
                <th>ID</th>
                <th>Internship Title</th>
                <th>Company</th>
                <th>Category</th>
                <th>Location</th>
                <th>Stipend</th>
                <th>Duration</th>
                <th>Deadline</th>
                <th>Actions</th>
            </tr>

            <?php if (count($internships) > 0): ?>

                <?php foreach ($internships as $internship): ?>

                    <tr>

                        <td><?php echo $internship["id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($internship["title"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["company"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["category_name"] ?? "Uncategorized"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["location"] ?? "Not specified"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["stipend"] ?? "Not specified"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["duration"] ?? "Not specified"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($internship["deadline"] ?? "Not specified"); ?>
                        </td>

                        <td>
    <a class="edit-btn"
       href="edit_internship.php?id=<?php echo $internship['id']; ?>">
        Edit
    </a>

    <form action="delete_internship.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this internship?');">

        <input type="hidden" name="id"
               value="<?php echo $internship['id']; ?>">

        <button type="submit" class="delete-btn">
            Delete
        </button>

    </form>
</td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="empty">
                        No internships available.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>

