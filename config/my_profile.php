
<?php
session_start();
require_once "database.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$message = "";
$error = "";

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");

    if ($name === "") {
        $error = "Name cannot be empty.";
    } elseif (strlen($name) > 100 || strlen($phone) > 15 || strlen($course) > 100) {
        $error = "Please check the length of your details.";
    } else {
        $stmt = $conn->prepare("
            UPDATE users
            SET name = ?, phone = ?, course = ?
            WHERE id = ?
        ");

        $stmt->execute([$name, $phone, $course, $user_id]);

        $_SESSION["name"] = $name;

        $message = "Your profile has been updated successfully!";
    }
}

// Fetch current student details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - InternConnect</title>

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
            margin-left: 20px;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        }

        h1 {
            color: #142b4a;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        input[readonly] {
            background: #f1f5f9;
            color: #64748b;
        }

        button {
            margin-top: 25px;
            padding: 12px 22px;
            background: #142b4a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .message {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            padding: 12px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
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

    <h1>My Profile</h1>

    <p>View and update your personal information.</p>

    <?php if ($message !== "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if ($error !== "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Full Name</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($user["name"]); ?>"
            maxlength="100"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            value="<?php echo htmlspecialchars($user["email"]); ?>"
            readonly
        >

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
            maxlength="15"
        >

        <label>Course</label>
        <input
            type="text"
            name="course"
            value="<?php echo htmlspecialchars($user["course"] ?? ""); ?>"
            maxlength="100"
        >

        <label>Account Created On</label>
        <input
            type="text"
            value="<?php echo htmlspecialchars($user["created_at"]); ?>"
            readonly
        >

        <button type="submit">Save Changes</button>

    </form>

    <a href="student_dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
