
<?php
session_start();

// Check whether student is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Only students can access this page
if ($_SESSION["role"] !== "student") {
    header("Location: admin_dashboard.php");
    exit();
}

require_once "database.php";

$user_id = $_SESSION["user_id"];
$message = "";
$messageType = "";

// Handle resume upload
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_FILES["resume"]) ||
        $_FILES["resume"]["error"] !== UPLOAD_ERR_OK
    ) {
        $message = "Please select a valid PDF resume.";
        $messageType = "error";

    } else {

        $file = $_FILES["resume"];

        // Check file size (maximum 2 MB)
        if ($file["size"] > 2 * 1024 * 1024) {

            $message = "Resume size must not exceed 2 MB.";
            $messageType = "error";

        } else {

            // Verify actual file MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file["tmp_name"]);

            if (
                $mimeType !== "application/pdf" ||
                strtolower(pathinfo($file["name"], PATHINFO_EXTENSION)) !== "pdf"
            ) {

                $message = "Only PDF files are allowed.";
                $messageType = "error";

            } else {

                // Generate a unique filename
                $newFileName = bin2hex(random_bytes(16)) . ".pdf";

                // Upload directory
                $uploadDirectory = __DIR__ . "/uploads/";

                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0755, true);
                }

                $destination = $uploadDirectory . $newFileName;

                if (move_uploaded_file($file["tmp_name"], $destination)) {

                    $filePath = "uploads/" . $newFileName;

                    try {

                        // Save resume information in database
                        $insert = $conn->prepare("
                            INSERT INTO resumes
                            (user_id, file_name, file_path)
                            VALUES (?, ?, ?)
                        ");

                        $insert->execute([
                            $user_id,
                            basename($file["name"]),
                            $filePath
                        ]);

                        header("Location: my_resume.php?upload=success");
                        exit();

                    } catch (PDOException $e) {

                        // Remove uploaded file if database insertion fails
                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $message = "Something went wrong while saving your resume.";
                        $messageType = "error";
                    }

                } else {

                    $message = "Resume upload failed. Please try again.";
                    $messageType = "error";
                }
            }
        }
    }
}

// Display success message
if (isset($_GET["upload"]) && $_GET["upload"] === "success") {
    $message = "Resume uploaded successfully!";
    $messageType = "success";
}

// Fetch latest resume belonging to this student
$query = $conn->prepare("
    SELECT *
    FROM resumes
    WHERE user_id = ?
    ORDER BY uploaded_at DESC, id DESC
    LIMIT 1
");

$query->execute([$user_id]);

$resume = $query->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Resume | InternConnect</title>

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
            max-width: 850px;
            margin: 45px auto;
        }

        h1 {
            color: #102a56;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        .card h2 {
            color: #102a56;
            margin-bottom: 18px;
        }

        .resume-box {
            background: #eff6ff;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .resume-box p {
            margin-bottom: 10px;
        }

        .resume-link {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin: 15px 0;
        }

        button {
            background: #102a56;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1e40af;
        }

        .message {
            padding: 13px;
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

        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #2563eb;
            text-decoration: none;
        }

    </style>

</head>

<body>

    <div class="navbar">

        <h2>InternConnect</h2>

        <a href="student_dashboard.php">
            Back to Dashboard
        </a>

    </div>

    <div class="container">

        <h1>My Resume</h1>

        <p class="subtitle">
            Upload and manage your resume for internship applications.
        </p>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <div class="card">

            <h2>Current Resume</h2>

            <?php if ($resume): ?>

                <div class="resume-box">

                    <p>
                        <strong>File Name:</strong>
                        <?php echo htmlspecialchars($resume["file_name"]); ?>
                    </p>

                    <p>
                        <strong>Uploaded On:</strong>
                        <?php echo htmlspecialchars($resume["uploaded_at"]); ?>
                    </p>

                    <a
                        class="resume-link"
                        href="<?php echo htmlspecialchars($resume["file_path"]); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View My Resume
                    </a>

                </div>

                <p>
                    Want to update your resume? Upload your latest version below.
                </p>

            <?php else: ?>

                <p>
                    You haven't uploaded a resume yet.
                    Upload your resume to get started!
                </p>

            <?php endif; ?>

        </div>

        <div class="card">

            <h2>Upload Resume</h2>

            <form method="POST" enctype="multipart/form-data">

                <label>
                    Select your resume (PDF only, maximum 2 MB):
                </label>

                <input
                    type="file"
                    name="resume"
                    accept=".pdf,application/pdf"
                    required
                >

                <button type="submit">
                    Upload Resume
                </button>

            </form>

        </div>

        <a href="student_dashboard.php" class="back-link">
            ← Return to Student Dashboard
        </a>

    </div>

</body>

</html>
