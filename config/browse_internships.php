
<?php
require_once "database.php";

// Get search and category filters
$search = trim($_GET["search"] ?? "");
$category_id = $_GET["category"] ?? "";

// Fetch all categories
$categoryQuery = $conn->query("SELECT * FROM categories ORDER BY category_name");
$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

// Build internship query
$sql = "SELECT internships.*, categories.category_name
        FROM internships
        LEFT JOIN categories
        ON internships.category_id = categories.id
        WHERE 1=1";

$params = [];

if ($search !== "") {
    $sql .= " AND (internships.title LIKE ? OR internships.company LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_id !== "" && ctype_digit($category_id)) {
    $sql .= " AND internships.category_id = ?";
    $params[] = $category_id;
}

$sql .= " ORDER BY internships.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$internships = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Internships - InternConnect</title>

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
            padding: 18px 40px;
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
            margin-left: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 20px;
        }

        h1 {
            color: #142b4a;
        }

        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            flex: 1;
            min-width: 180px;
        }

        button {
            background: #142b4a;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        .internship-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .internship-card h2 {
            color: #142b4a;
            margin-top: 0;
        }

        .company {
            color: #2563eb;
            font-weight: bold;
        }

        .details {
            color: #475569;
            line-height: 1.8;
        }

        .apply-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 10px;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            color: #64748b;
        }
    </style>
</head>

<body>

<nav>
    <h2>InternConnect</h2>

    <div>
        <a href="student_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <h1>Explore Internships</h1>
    <p>Find opportunities that match your skills and interests.</p>

    <form method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search by title or company"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category">
            <option value="">All Categories</option>

            <?php foreach ($categories as $category) { ?>
                <option
                    value="<?php echo $category['id']; ?>"
                    <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>
            <?php } ?>

        </select>

        <button type="submit">Search</button>

    </form>

    <h2>Available Opportunities</h2>

    <?php if (count($internships) > 0) { ?>

        <?php foreach ($internships as $internship) { ?>

            <div class="internship-card">

                <h2>
                    <?php echo htmlspecialchars($internship['title']); ?>
                </h2>

                <p class="company">
                    <?php echo htmlspecialchars($internship['company']); ?>
                </p>

                <p class="details">
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($internship['category_name'] ?? 'Not specified'); ?>
                    <br>

                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($internship['location'] ?? 'Not specified'); ?>
                    <br>

                    <strong>Stipend:</strong>
                    <?php echo htmlspecialchars($internship['stipend'] ?? 'Not specified'); ?>
                    <br>

                    <strong>Duration:</strong>
                    <?php echo htmlspecialchars($internship['duration'] ?? 'Not specified'); ?>
                    <br>

                    <strong>Deadline:</strong>
                    <?php echo htmlspecialchars($internship['deadline'] ?? 'Not specified'); ?>
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars($internship['description'] ?? '')); ?>
                </p>

                <a href="apply.php?id=<?php echo $internship['id']; ?>" class="apply-btn">Apply Now</a>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            <h3>No internships found!</h3>
            <p>Try another search or category.</p>
        </div>

    <?php } ?>

</div>

</body>
</html>
