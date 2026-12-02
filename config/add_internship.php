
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

$message = "";
$error = "";

// Fetch categories for the dropdown
$categoryQuery = $conn->query("SELECT * FROM categories ORDER BY category_name");
$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

// Process the form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $company = trim($_POST["company"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $stipend = trim($_POST["stipend"] ?? "");
    $duration = trim($_POST["duration"] ?? "");
    $category_id = $_POST["category_id"] ?? "";
    $deadline = $_POST["deadline"] ?? "";

    if (
        $title === "" ||
        $company === "" ||
        $description === "" ||
        $location === "" ||
        $stipend === "" ||
        $duration === "" ||
        $category_id === "" ||
        $deadline === ""
    ) {
        $error = "Please fill in all the fields.";
    } else {

        // Check whether the selected category exists
        $checkCategory = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $checkCategory->execute([$category_id]);

        if (!$checkCategory->fetch()) {
            $error = "Please select a valid category.";
        } else {
            $insertQuery = $conn->prepare("
                INSERT INTO internships
                (title, company, description, location, stipend, duration, category_id, deadline)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $insertQuery->execute([
                $title,
                $company,
                $description,
                $location,
                $stipend,
                $duration,
                $category_id,
                $deadline
            ]);

            header("Location: manage_internships.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Internship - InternConnect</title>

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
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h1 {
            color: #142b4a;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            color: #334155;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<nav>
    <h2>InternConnect | Admin</h2>
    <a href="manage_internships.php">Back to Internships</a>
</nav>

<div class="container">

    <div class="form-box">

        <h1>Add New Internship</h1>
        <p>Enter the details of the new internship opportunity.</p>

        <?php if ($error !== ""): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Internship Title</label>
            <input type="text" name="title" required
                   value="<?php echo htmlspecialchars($_POST["title"] ?? ""); ?>">

            <label>Company Name</label>
            <input type="text" name="company" required
                   value="<?php echo htmlspecialchars($_POST["company"] ?? ""); ?>">

            <label>Description</label>
            <textarea name="description" required><?php
                echo htmlspecialchars($_POST["description"] ?? "");
            ?></textarea>

            <label>Location</label>
            <input type="text" name="location" required
                   value="<?php echo htmlspecialchars($_POST["location"] ?? ""); ?>">

            <label>Stipend</label>
            <input type="text" name="stipend" required
                   placeholder="Example: ₹8,000/month"
                   value="<?php echo htmlspecialchars($_POST["stipend"] ?? ""); ?>">

            <label>Duration</label>
            <input type="text" name="duration" required
                   placeholder="Example: 3 Months"
                   value="<?php echo htmlspecialchars($_POST["duration"] ?? ""); ?>">

            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category["id"]; ?>"
                        <?php echo (($_POST["category_id"] ?? "") == $category["id"]) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($category["category_name"]); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label>Application Deadline</label>
            <input type="date" name="deadline" required
                   value="<?php echo htmlspecialchars($_POST["deadline"] ?? ""); ?>">

            <button type="submit">Add Internship</button>

        </form>

    </div>

</div>

</body>
</html>
