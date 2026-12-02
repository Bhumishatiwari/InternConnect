
<?php
require_once "database.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if (
        empty($name) || empty($email) ||
        empty($password) || empty($phone) ||
        empty($course)
    ) {
        $message = "Please fill all the fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->execute([$email]);

        if ($check->fetch()) {

            $message = "This email is already registered.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (name, email, password, phone, course)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if ($stmt->execute([
                $name,
                $email,
                $hashedPassword,
                $phone,
                $course
            ])) {

                $message = "Registration successful! You can now login.";
                $messageType = "success";

            } else {

                $message = "Something went wrong. Please try again.";
                $messageType = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Registration | InternConnect</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eef3fa;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 25px;
}

.container {
    background: white;
    width: 100%;
    max-width: 480px;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

h1 {
    color: #174ea6;
    text-align: center;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #334155;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #174ea6;
}

button {
    width: 100%;
    padding: 14px;
    background: #174ea6;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #123d78;
}

.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 6px;
    text-align: center;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.login-link {
    text-align: center;
    margin-top: 20px;
    color: #64748b;
}

.login-link a {
    color: #174ea6;
    text-decoration: none;
    font-weight: bold;
}

</style>
</head>

<body>

<div class="container">

    <h1>Join InternConnect</h1>

    <p class="subtitle">
        Create your student account and explore opportunities.
    </p>

    <?php if (!empty($message)): ?>

        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="name"
               placeholder="Enter your full name"
               required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimum 8 characters"
               minlength="8" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter your phone number"
               required>

        <label>Course</label>
        <input type="text" name="course"
               placeholder="e.g. B.Tech Computer Science"
               required>

        <button type="submit">
            Create Account
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
