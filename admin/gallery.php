
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require "../config/database.php";

$message = "";

// Upload a new photo
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["upload_image"])) {

    $title = trim($_POST["title"]);

    if (
        $title != "" &&
        isset($_FILES["image"]) &&
        $_FILES["image"]["error"] === UPLOAD_ERR_OK
    ) {

        $file = $_FILES["image"];

        if ($file["size"] > 5 * 1024 * 1024) {
            $message = "Image must be smaller than 5 MB.";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (isset($allowedTypes[$mime])) {

                $extension = $allowedTypes[$mime];
                $fileName = bin2hex(random_bytes(16)) . "." . $extension;

                $uploadFolder = "../uploads/gallery/";
                $filePath = $uploadFolder . $fileName;

                if (move_uploaded_file($file["tmp_name"], $filePath)) {

                    $imagePath = "uploads/gallery/" . $fileName;

                    $stmt = $conn->prepare(
                        "INSERT INTO gallery (title, image_path)
                         VALUES (?, ?)"
                    );

                    $stmt->bind_param("ss", $title, $imagePath);

                    if ($stmt->execute()) {
                        $message = "Photo uploaded successfully!";
                    } else {
                        unlink($filePath);
                        $message = "Could not save photo information.";
                    }

                    $stmt->close();

                } else {
                    $message = "Photo upload failed.";
                }

            } else {
                $message = "Only JPG, PNG and WEBP images are allowed.";
            }
        }

    } else {
        $message = "Please enter a title and select an image.";
    }
}

// Delete a photo
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = $conn->prepare(
        "SELECT image_path FROM gallery WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $photo = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($photo) {

        $imagePath = "../" . $photo["image_path"];

        $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            if (is_file($imagePath)) {
                unlink($imagePath);
            }

            $message = "Photo deleted successfully!";
        }

        $stmt->close();
    }
}

// Get all photos
$result = $conn->query(
    "SELECT * FROM gallery ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery | Class Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="dashboard-container">

    <h1>Manage Gallery</h1>
    <p>Upload and manage student community photos.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="dashboard-card">

        <h2>Upload New Photo</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Photo Title</label>
            <input type="text" name="title" required>

            <label>Select Photo</label>
            <input type="file" name="image"
                   accept=".jpg,.jpeg,.png,.webp" required>

            <p>Maximum image size: 5 MB.</p>

            <button type="submit" name="upload_image">
                Upload Photo
            </button>

        </form>

    </div>

    <div class="dashboard-card" style="margin-top: 25px;">

        <h2>Existing Photos</h2>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($photo = $result->fetch_assoc()): ?>

                <h3>
                    <?php echo htmlspecialchars($photo["title"]); ?>
                </h3>

                <img
                    src="../<?php echo htmlspecialchars($photo["image_path"]); ?>"
                    alt="<?php echo htmlspecialchars($photo["title"]); ?>"
                    style="width:200px; max-width:100%; border-radius:10px;"
                >

                <form method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this photo?');">

                    <input type="hidden" name="delete_id"
                        value="<?php echo $photo["id"]; ?>">

                    <button type="submit">Delete Photo</button>

                </form>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No photos have been uploaded yet.</p>

        <?php endif; ?>

    </div>

    <p><a href="../dashboard.php">Back to Dashboard</a></p>

</main>

</body>
</html>
