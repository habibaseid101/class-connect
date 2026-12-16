
<?php
session_start();

// Check if administrator is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$admin_username = htmlspecialchars($_SESSION["admin_username"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Connect | Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="index.php" class="logo">
            Class<span>Connect.</span>
        </a>

        <a href="logout.php" class="login-btn">Logout</a>
    </nav>
</header>

<main class="dashboard-container">

    <h1>Administrator Dashboard</h1>

    <p>Welcome, <?php echo $admin_username; ?>!</p>

    <p>Manage the academic and student community portal.</p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h2>Courses</h2>
            <p>Manage courses and learning materials.</p>
            <a href="admin/courses.php">Manage Courses</a>
        </div>

        <div class="dashboard-card">
            <h2>Announcements</h2>
            <p>Publish and manage announcements.</p>
            <a href="admin/announcements.php">Manage Announcements</a>
        </div>

        <div class="dashboard-card">
            <h2>Events</h2>
            <p>Manage academic events and festivals.</p>
            <a href="admin/events.php">Manage Events</a>
        </div>

        <div class="dashboard-card">
            <h2>Gallery</h2>
            <p>Manage student community photos.</p>
            <a href="admin/gallery.php">Manage Gallery</a>
        </div>

        <div class="dashboard-card">
            <h2>Articles</h2>
            <p>Publish and manage educational articles.</p>
            <a href="admin/articles.php">Manage Articles</a>
        </div>

    </div>

</main>

<footer>
    <p>&copy; 2026 Class Connect. All Rights Reserved.</p>
</footer>

</body>
</html>
