
<?php
session_start();

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only admin can add categories
if ($_SESSION["role"] !== "admin") {
    header("Location: student_dashboard.php");
    exit();
}

require_once "database.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_categories.php");
    exit();
}

// Get category name
$category_name = trim($_POST["category_name"] ?? "");

// Validate category name
if ($category_name === "" || strlen($category_name) > 100) {
    header("Location: manage_categories.php?message=invalid");
    exit();
}

// Check whether category already exists
$check = $conn->prepare("
    SELECT id
    FROM categories
    WHERE LOWER(category_name) = LOWER(?)
");

$check->execute([$category_name]);

if ($check->fetch()) {
    header("Location: manage_categories.php?message=exists");
    exit();
}

// Insert new category
$insert = $conn->prepare("
    INSERT INTO categories (category_name)
    VALUES (?)
");

$insert->execute([$category_name]);

header("Location: manage_categories.php?message=added");
exit();
?>
