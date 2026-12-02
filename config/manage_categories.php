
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

// Fetch all categories and count their internships
$query = $conn->query("
    SELECT
        categories.id,
        categories.category_name,
        COUNT(internships.id) AS total_internships
    FROM categories
    LEFT JOIN internships
        ON categories.id = internships.category_id
    GROUP BY categories.id, categories.category_name
    ORDER BY categories.id ASC
");

$categories = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | InternConnect</title>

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

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1000px;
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

        .form-container,
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h2 {
            color: #102a56;
            margin-bottom: 18px;
            font-size: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        button {
            background: #102a56;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1e40af;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eaf1fb;
            color: #102a56;
        }

        .count {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: bold;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-message {
            text-align: center;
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

        <h1>Manage Categories</h1>

        <p class="subtitle">
            Add and manage internship categories.
        </p>

        <?php if (isset($_GET["message"])): ?>

            <?php if ($_GET["message"] === "added"): ?>
                <div class="message success">
                    Category added successfully!
                </div>

            <?php elseif ($_GET["message"] === "deleted"): ?>
                <div class="message success">
                    Category deleted successfully!
                </div>

            <?php elseif ($_GET["message"] === "exists"): ?>
                <div class="message error">
                    This category already exists!
                </div>

            <?php elseif ($_GET["message"] === "used"): ?>
                <div class="message error">
                    This category cannot be deleted because internships are using it.
                </div>

            <?php elseif ($_GET["message"] === "invalid"): ?>
                <div class="message error">
                    Invalid category request.
                </div>
            <?php endif; ?>

        <?php endif; ?>

        <!-- Add Category Form -->

        <div class="form-container">

            <h2>Add New Category</h2>

            <form action="add_category.php" method="POST">

                <input
                    type="text"
                    name="category_name"
                    placeholder="Enter category name"
                    maxlength="100"
                    required
                >

                <button type="submit">
                    Add Category
                </button>

            </form>

        </div>

        <!-- Categories Table -->

        <div class="table-container">

            <h2>All Categories</h2>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Total Internships</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($categories) > 0): ?>

                        <?php foreach ($categories as $category): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($category["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($category["category_name"]); ?>
                                </td>

                                <td>
                                    <span class="count">
                                        <?php echo htmlspecialchars($category["total_internships"]); ?>
                                    </span>
                                </td>

                                <td>

                                    <form
                                        action="delete_category.php"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="category_id"
                                            value="<?php echo htmlspecialchars($category["id"]); ?>"
                                        >

                                        <button
                                            type="submit"
                                            style="background:#dc2626;"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-message">
                                No categories found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
