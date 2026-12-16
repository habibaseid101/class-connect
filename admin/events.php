
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require "../config/database.php";

$message = "";
$editingEvent = null;

// Delete event
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Event deleted successfully!";
    $stmt->close();
}

// Add or update event
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["save_event"])) {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $event_date = $_POST["event_date"];

    if ($title != "" && $description != "" && $event_date != "") {

        if (!empty($_POST["event_id"])) {

            $id = (int) $_POST["event_id"];

            $stmt = $conn->prepare(
                "UPDATE events
                 SET title = ?, description = ?, event_date = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "sssi",
                $title,
                $description,
                $event_date,
                $id
            );

            if ($stmt->execute()) {
                $message = "Event updated successfully!";
            }

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO events (title, description, event_date)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $title,
                $description,
                $event_date
            );

            if ($stmt->execute()) {
                $message = "Event added successfully!";
            }
        }

        $stmt->close();

    } else {
        $message = "Please fill in all fields.";
    }
}

// Get event for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editingEvent = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all events
$result = $conn->query("SELECT * FROM events ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events | Class Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="dashboard-container">

    <h1>Manage Events</h1>
    <p>Add, edit and delete academic events and festivals.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="dashboard-card">

        <h2>
            <?php echo $editingEvent ? "Edit Event" : "Add New Event"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="event_id"
                value="<?php echo $editingEvent ? $editingEvent["id"] : ""; ?>">

            <label>Event Title</label>
            <input type="text" name="title"
                value="<?php echo htmlspecialchars($editingEvent["title"] ?? ""); ?>"
                required>

            <label>Event Description</label>
            <textarea name="description" rows="5" required><?php
                echo htmlspecialchars($editingEvent["description"] ?? "");
            ?></textarea>

            <label>Event Date</label>
            <input type="date" name="event_date"
                value="<?php echo htmlspecialchars($editingEvent["event_date"] ?? ""); ?>"
                required>

            <button type="submit" name="save_event">
                <?php echo $editingEvent ? "Update Event" : "Add Event"; ?>
            </button>

            <?php if ($editingEvent): ?>
                <a href="events.php">Cancel Edit</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="dashboard-card" style="margin-top: 25px;">

        <h2>Existing Events</h2>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($event = $result->fetch_assoc()): ?>

                <h3><?php echo htmlspecialchars($event["title"]); ?></h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($event["description"])); ?>
                </p>

                <p>
                    Date: <?php echo htmlspecialchars($event["event_date"]); ?>
                </p>

                <a href="events.php?edit=<?php echo $event["id"]; ?>">
                    Edit
                </a>

                <form method="POST" style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this event?');">

                    <input type="hidden" name="delete_id"
                        value="<?php echo $event["id"]; ?>">

                    <button type="submit">Delete</button>

                </form>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No events have been added yet.</p>

        <?php endif; ?>

    </div>

    <p><a href="../dashboard.php">Back to Dashboard</a></p>

</main>

</body>
</html>
