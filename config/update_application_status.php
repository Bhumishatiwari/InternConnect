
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
    header("Location: manage_applications.php");
    exit();
}

$application_id = filter_input(INPUT_POST, "application_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

$allowed_statuses = [
    "Pending",
    "Shortlisted",
    "Rejected",
    "Selected"
];

if (
    !$application_id ||
    $application_id < 1 ||
    !in_array($status, $allowed_statuses, true)
) {
    header("Location: manage_applications.php?update=invalid");
    exit();
}

// Check whether application exists
$check = $conn->prepare(
    "SELECT id FROM applications WHERE id = ?"
);
$check->execute([$application_id]);

if (!$check->fetch()) {
    header("Location: manage_applications.php?update=notfound");
    exit();
}

// Update status
$update = $conn->prepare(
    "UPDATE applications SET status = ? WHERE id = ?"
);

$update->execute([$status, $application_id]);

header("Location: manage_applications.php?update=success");
exit();
?>
