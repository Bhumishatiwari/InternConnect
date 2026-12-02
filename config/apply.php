
<?php
session_start();
require_once "database.php";

// Only logged-in students can apply
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Get internship ID from URL
$internship_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$internship_id || $internship_id < 1) {
    die("Invalid internship ID.");
}

// Fetch internship details
$stmt = $conn->prepare("SELECT * FROM internships WHERE id = ?");
$stmt->execute([$internship_id]);
$internship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$internship) {
    die("Internship not found.");
}

// Check whether student has already applied
$stmt = $conn->prepare(
    "SELECT id FROM applications WHERE user_id = ? AND internship_id = ?"
);
$stmt->execute([$_SESSION["user_id"], $internship_id]);
$alreadyApplied = $stmt->fetch();

$error = "";
$success = "";

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$alreadyApplied) {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please refresh the page and try again.";
    } elseif (!isset($_FILES["resume"])) {
        $error = "Please upload your resume.";
    } elseif ($_FILES["resume"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Resume upload failed. Please try again.";
    } elseif ($_FILES["resume"]["size"] > 2 * 1024 * 1024) {
        $error = "Resume must be smaller than 2 MB.";
    } else {

        $originalName = $_FILES["resume"]["name"];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Check PDF file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES["resume"]["tmp_name"]);
        finfo_close($finfo);

        if ($extension !== "pdf" || $mimeType !== "application/pdf") {
            $error = "Only PDF resumes are allowed.";
        } else {

            $uploadDirectory = __DIR__ . "/uploads/";

            if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
                $error = "The uploads folder is missing or not writable.";
            } else {

                $newFileName = bin2hex(random_bytes(16)) . ".pdf";
                $destination = $uploadDirectory . $newFileName;
                $relativePath = "uploads/" . $newFileName;

                if (move_uploaded_file($_FILES["resume"]["tmp_name"], $destination)) {

                    try {
                        $conn->beginTransaction();

                        // Save resume information
                        $resumeStmt = $conn->prepare(
                            "INSERT INTO resumes (user_id, file_name, file_path)
                             VALUES (?, ?, ?)"
                        );

                        $resumeStmt->execute([
                            $_SESSION["user_id"],
                            basename($originalName),
                            $relativePath
                        ]);

                        $resume_id = $conn->lastInsertId();

                        // Save internship application
                        $applicationStmt = $conn->prepare(
                            "INSERT INTO applications (user_id, internship_id, resume_id)
                             VALUES (?, ?, ?)"
                        );

                        $applicationStmt->execute([
                            $_SESSION["user_id"],
                            $internship_id,
                            $resume_id
                        ]);

                        $conn->commit();

                        $success = "Your application has been submitted successfully!";
                        $alreadyApplied = true;

                    } catch (PDOException $e) {

                        if ($conn->inTransaction()) {
                            $conn->rollBack();
                        }

                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $error = "Unable to submit your application. You may have already applied.";
                    }

                } else {
                    $error = "Unable to save your resume. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Internship - InternConnect</title>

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
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 650px;
            margin: 45px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        }

        h1, h2 {
            color: #142b4a;
        }

        .details {
            background: #f1f5f9;
            padding: 18px;
            border-radius: 8px;
            line-height: 1.8;
        }

        label {
            display: block;
            margin-top: 25px;
            font-weight: bold;
            color: #334155;
        }

        input[type="file"] {
            margin-top: 12px;
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            margin-top: 22px;
            padding: 12px 25px;
            background: #142b4a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin: 18px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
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
    <a href="student_dashboard.php">
        <strong>InternConnect</strong>
    </a>
</nav>

<div class="container">

    <h1>Apply for Internship</h1>

    <div class="details">
        <h2><?php echo htmlspecialchars($internship["title"]); ?></h2>

        <strong>Company:</strong>
        <?php echo htmlspecialchars($internship["company"]); ?><br>

        <strong>Location:</strong>
        <?php echo htmlspecialchars($internship["location"] ?? "Not specified"); ?><br>

        <strong>Stipend:</strong>
        <?php echo htmlspecialchars($internship["stipend"] ?? "Not specified"); ?><br>

        <strong>Duration:</strong>
        <?php echo htmlspecialchars($internship["duration"] ?? "Not specified"); ?>
    </div>

    <?php if ($success !== "") { ?>

        <div class="message success">
            <?php echo htmlspecialchars($success); ?>
        </div>

    <?php } elseif ($alreadyApplied) { ?>

        <div class="message error">
            You have already applied for this internship.
        </div>

    <?php } else { ?>

        <?php if ($error !== "") { ?>
            <div class="message error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <label>Upload Your Resume (PDF only)</label>

            <input type="file" name="resume"
                   accept=".pdf,application/pdf" required>

            <p>Maximum file size: 2 MB</p>

            <button type="submit">Submit Application</button>

        </form>

    <?php } ?>

    <a class="back" href="browse_internships.php">
        ← Back to Internships
    </a>

</div>

</body>
</html>
