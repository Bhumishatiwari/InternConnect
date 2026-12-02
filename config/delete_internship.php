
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_internships.php");
    exit();
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: manage_internships.php");
    exit();
}

// Check whether applications already exist
$checkQuery = $conn->prepare(
    "SELECT COUNT(*) FROM applications WHERE internship_id = ?"
);
$checkQuery->execute([$id]);

$applicationCount = $checkQuery->fetchColumn();

if ($applicationCount > 0) {
    header("Location: manage_internships.php?delete=blocked");
    exit();
}

// Delete internship if it has no applications
$deleteQuery = $conn->prepare(
    "DELETE FROM internships WHERE id = ?"
);
$deleteQuery->execute([$id]);

if ($deleteQuery->rowCount() > 0) {
    header("Location: manage_internships.php?delete=success");
} else {
    header("Location: manage_internships.php?delete=notfound");
}

exit();
?>
