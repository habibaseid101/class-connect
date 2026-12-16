
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}




// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require "../config/database.php";

$message = "";
$editingCourse = null;



// Verify CSRF token for POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals(
            $_SESSION["csrf_token"],
            $_POST["csrf_token"]
        )
    ) {
        die("Invalid security token. Please refresh the page and try again.");
    }
}

$uploadDirectory = __DIR__ . "/../uploads/materials/";





// Create materials folder if it does not exist
if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

// Delete a course
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = $conn->prepare(
        "SELECT material_file FROM courses WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $courseFile = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare(
        "DELETE FROM courses WHERE id = ?"
    );
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        if (!empty($courseFile["material_file"])) {
            $oldPath = __DIR__ . "/../" .
                $courseFile["material_file"];

            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $message = "Course deleted successfully!";
    }

    $stmt->close();
}

// Add or update a course
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["save_course"])) {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $newFilePath = null;
    $uploadError = "";

    // Check whether a file was selected
    if (isset($_FILES["material_file"]) &&
        $_FILES["material_file"]["error"] != UPLOAD_ERR_NO_FILE) {

        $file = $_FILES["material_file"];

        if ($file["error"] != UPLOAD_ERR_OK) {

            $uploadError = "File upload failed.";

        } elseif ($file["size"] > 10 * 1024 * 1024) {

            $uploadError = "File must be 10 MB or smaller.";

        } else {

            $allowedTypes = [
                "pdf" => ["application/pdf"],
                "doc" => ["application/msword"],
                "docx" => [
                    "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                ],
                "ppt" => ["application/vnd.ms-powerpoint"],
                "pptx" => [
                    "application/vnd.openxmlformats-officedocument.presentationml.presentation"
                ]
            ];

            $extension = strtolower(
                pathinfo($file["name"], PATHINFO_EXTENSION)
            );

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file["tmp_name"]);

            if (!isset($allowedTypes[$extension]) ||
                !in_array($mimeType, $allowedTypes[$extension])) {

                $uploadError = "Only PDF, Word and PowerPoint files are allowed.";

            } else {

                $newFileName = bin2hex(random_bytes(16))
                    . "." . $extension;

                if (move_uploaded_file(
                    $file["tmp_name"],
                    $uploadDirectory . $newFileName
                )) {
                    $newFilePath = "uploads/materials/" . $newFileName;
                } else {
                    $uploadError = "Could not save the uploaded file.";
                }
            }
        }
    }

    if ($title == "" || $description == "") {

        $message = "Please fill in the course title and description.";

    } elseif ($uploadError != "") {

        $message = $uploadError;

    } else {

        if (!empty($_POST["course_id"])) {

            $id = (int) $_POST["course_id"];

            if ($newFilePath !== null) {

                $stmt = $conn->prepare(
                    "SELECT material_file FROM courses WHERE id = ?"
                );
                $stmt->bind_param("i", $id);
                $stmt->execute();

                $oldCourse = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                $stmt = $conn->prepare(
                    "UPDATE courses
                     SET title = ?, description = ?, material_file = ?
                     WHERE id = ?"
                );

                $stmt->bind_param(
                    "sssi",
                    $title,
                    $description,
                    $newFilePath,
                    $id
                );

            } else {

                $stmt = $conn->prepare(
                    "UPDATE courses
                     SET title = ?, description = ?
                     WHERE id = ?"
                );

                $stmt->bind_param(
                    "ssi",
                    $title,
                    $description,
                    $id
                );
            }

            if ($stmt->execute()) {

                $message = "Course updated successfully!";

                if ($newFilePath !== null &&
                    !empty($oldCourse["material_file"])) {

                    $oldPath = __DIR__ . "/../" .
                        $oldCourse["material_file"];

                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

            } else {
                $message = "Could not update the course.";
            }

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO courses
                 (title, description, material_file)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $title,
                $description,
                $newFilePath
            );

            if ($stmt->execute()) {
                $message = "Course added successfully!";
            } else {
                $message = "Could not add the course.";
            }
        }

        $stmt->close();
    }
}

// Get course information for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM courses WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editingCourse = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

// Get all courses
$result = $conn->query(
    "SELECT * FROM courses ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses | Class Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="dashboard-container">

    <h1>Manage Courses</h1>
    <p>Add, edit, delete courses and upload learning materials.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="dashboard-card">

        <h2>
            <?php echo $editingCourse
                ? "Edit Course"
                : "Add New Course"; ?>
        </h2>

        <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <input type="hidden" name="course_id"
                value="<?php echo $editingCourse
                    ? $editingCourse["id"] : ""; ?>">

            <label>Course Title</label>

            <input type="text" name="title"
                value="<?php echo htmlspecialchars(
                    $editingCourse["title"] ?? ""
                ); ?>" required>

            <label>Course Description</label>

            <textarea name="description"
                rows="5" required><?php
                echo htmlspecialchars(
                    $editingCourse["description"] ?? ""
                );
            ?></textarea>

            <label>Upload Learning Material</label>

            <input type="file" name="material_file"
                accept=".pdf,.doc,.docx,.ppt,.pptx">

            <p>Allowed formats: PDF, Word and PowerPoint. Maximum size: 10 MB.</p>

            <?php if (!empty($editingCourse["material_file"])): ?>
                <p>Current material:
                    <a href="../<?php echo htmlspecialchars(
                        $editingCourse["material_file"]
                    ); ?>" target="_blank">View File</a>
                </p>
            <?php endif; ?>

            <button type="submit" name="save_course">
                <?php echo $editingCourse
                    ? "Update Course"
                    : "Add Course"; ?>
            </button>

            <?php if ($editingCourse): ?>
                <a href="courses.php">Cancel Edit</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="dashboard-card" style="margin-top: 25px;">

        <h2>Existing Courses</h2>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($course = $result->fetch_assoc()): ?>

                <h3>
                    <?php echo htmlspecialchars($course["title"]); ?>
                </h3>

                <p>
                    <?php echo nl2br(
                        htmlspecialchars($course["description"])
                    ); ?>
                </p>

                <?php if (!empty($course["material_file"])): ?>
                    <p>
                        <a href="../<?php echo htmlspecialchars(
                            $course["material_file"]
                        ); ?>" target="_blank">View Material</a>
                    </p>
                <?php else: ?>
                    <p>No material uploaded yet.</p>
                <?php endif; ?>

                <a href="courses.php?edit=<?php echo $course["id"]; ?>">
                    Edit
                </a>

                <form method="POST" style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this course?');">
                    <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                    <input type="hidden" name="delete_id"
                        value="<?php echo $course["id"]; ?>">

                    <button type="submit">Delete</button>

                </form>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No courses have been added yet.</p>

        <?php endif; ?>

    </div>

    <p><a href="../dashboard.php">Back to Dashboard</a></p>

</main>

</body>
</html>
