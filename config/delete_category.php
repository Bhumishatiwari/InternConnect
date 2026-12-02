
<?php
session_start();

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only admin can delete categories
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

// Get category ID
$category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

// Validate ID
if (!$category_id || $category_id < 1) {
    header("Location: manage_categories.php?message=invalid");
    exit();
}

// Check whether category exists
$check = $conn->prepare("
    SELECT id
    FROM categories
    WHERE id = ?
");

$check->execute([$category_id]);

if (!$check->fetch()) {
    header("Location: manage_categories.php?message=invalid");
    exit();
}

// Check whether internships are using this category
$usageCheck = $conn->prepare("
    SELECT COUNT(*)
    FROM internships
    WHERE category_id = ?
");

$usageCheck->execute([$category_id]);

$internshipCount = $usageCheck->fetchColumn();

if ($internshipCount > 0) {
    header("Location: manage_categories.php?message=used");
    exit();
}

// Delete category
$delete = $conn->prepare("
    DELETE FROM categories
    WHERE id = ?
");

$delete->execute([$category_id]);

header("Location: manage_categories.php?message=deleted");
exit();
?>
