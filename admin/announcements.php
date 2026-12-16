
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require "../config/database.php";

$message = "";
$editingAnnouncement = null;

// Delete announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = $conn->prepare(
        "DELETE FROM announcements WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Announcement deleted successfully!";
    $stmt->close();
}

// Add or update announcement
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["save_announcement"])) {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if ($title != "" && $content != "") {

        if (!empty($_POST["announcement_id"])) {

            $id = (int) $_POST["announcement_id"];

            $stmt = $conn->prepare(
                "UPDATE announcements SET title = ?, content = ? WHERE id = ?"
            );
            $stmt->bind_param("ssi", $title, $content, $id);

            if ($stmt->execute()) {
                $message = "Announcement updated successfully!";
            }

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO announcements (title, content) VALUES (?, ?)"
            );
            $stmt->bind_param("ss", $title, $content);

            if ($stmt->execute()) {
                $message = "Announcement added successfully!";
            }
        }

        $stmt->close();

    } else {
        $message = "Please fill in all fields.";
    }
}

// Get announcement for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM announcements WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editingAnnouncement = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all announcements
$result = $conn->query(
    "SELECT * FROM announcements ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements | Class Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="dashboard-container">

    <h1>Manage Announcements</h1>
    <p>Add, edit and delete announcements.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="dashboard-card">

        <h2>
            <?php echo $editingAnnouncement
                ? "Edit Announcement"
                : "Add New Announcement"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="announcement_id"
                value="<?php echo $editingAnnouncement
                    ? $editingAnnouncement["id"] : ""; ?>">

            <label>Announcement Title</label>
            <input type="text" name="title"
                value="<?php echo htmlspecialchars(
                    $editingAnnouncement["title"] ?? ""
                ); ?>" required>

            <label>Announcement Content</label>
            <textarea name="content" rows="5" required><?php
                echo htmlspecialchars(
                    $editingAnnouncement["content"] ?? ""
                );
            ?></textarea>

            <button type="submit" name="save_announcement">
                <?php echo $editingAnnouncement
                    ? "Update Announcement"
                    : "Add Announcement"; ?>
            </button>

            <?php if ($editingAnnouncement): ?>
                <a href="announcements.php">Cancel Edit</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="dashboard-card" style="margin-top: 25px;">

        <h2>Existing Announcements</h2>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($announcement = $result->fetch_assoc()): ?>

                <h3>
                    <?php echo htmlspecialchars($announcement["title"]); ?>
                </h3>

                <p>
                    <?php echo nl2br(
                        htmlspecialchars($announcement["content"])
                    ); ?>
                </p>

                <a href="announcements.php?edit=<?php
                    echo $announcement["id"];
                ?>">Edit</a>

                <form method="POST" style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this announcement?');">

                    <input type="hidden" name="delete_id"
                        value="<?php echo $announcement["id"]; ?>">

                    <button type="submit">Delete</button>

                </form>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No announcements have been added yet.</p>

        <?php endif; ?>

    </div>

    <p><a href="../dashboard.php">Back to Dashboard</a></p>

</main>

</body>
</html>
