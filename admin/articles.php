
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require "../config/database.php";

$message = "";
$editingArticle = null;

// Delete article
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int) $_POST["delete_id"];

    $stmt = $conn->prepare(
        "DELETE FROM articles WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Article deleted successfully!";
    $stmt->close();
}

// Add or update article
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["save_article"])) {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if ($title != "" && $content != "") {

        if (!empty($_POST["article_id"])) {

            $id = (int) $_POST["article_id"];

            $stmt = $conn->prepare(
                "UPDATE articles
                 SET title = ?, content = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("ssi", $title, $content, $id);

            if ($stmt->execute()) {
                $message = "Article updated successfully!";
            }

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO articles (title, content)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $title, $content);

            if ($stmt->execute()) {
                $message = "Article added successfully!";
            }
        }

        $stmt->close();

    } else {
        $message = "Please fill in all fields.";
    }
}

// Get article for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM articles WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editingArticle = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all articles
$result = $conn->query(
    "SELECT * FROM articles ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles | Class Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="dashboard-container">

    <h1>Manage Educational Articles</h1>
    <p>Add, edit and delete educational articles.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="dashboard-card">

        <h2>
            <?php echo $editingArticle
                ? "Edit Article"
                : "Add New Article"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="article_id"
                value="<?php echo $editingArticle
                    ? $editingArticle["id"] : ""; ?>">

            <label>Article Title</label>

            <input type="text" name="title"
                value="<?php echo htmlspecialchars(
                    $editingArticle["title"] ?? ""
                ); ?>" required>

            <label>Article Content</label>

            <textarea name="content" rows="8" required><?php
                echo htmlspecialchars(
                    $editingArticle["content"] ?? ""
                );
            ?></textarea>

            <button type="submit" name="save_article">
                <?php echo $editingArticle
                    ? "Update Article"
                    : "Add Article"; ?>
            </button>

            <?php if ($editingArticle): ?>
                <a href="articles.php">Cancel Edit</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="dashboard-card" style="margin-top: 25px;">

        <h2>Existing Articles</h2>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($article = $result->fetch_assoc()): ?>

                <h3>
                    <?php echo htmlspecialchars($article["title"]); ?>
                </h3>

                <p>
                    <?php echo nl2br(
                        htmlspecialchars($article["content"])
                    ); ?>
                </p>

                <a href="articles.php?edit=<?php echo $article["id"]; ?>">
                    Edit
                </a>

                <form method="POST" style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this article?');">

                    <input type="hidden" name="delete_id"
                        value="<?php echo $article["id"]; ?>">

                    <button type="submit">Delete</button>

                </form>

                <hr>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No articles have been added yet.</p>

        <?php endif; ?>

    </div>

    <p><a href="../dashboard.php">Back to Dashboard</a></p>

</main>
 <?php include "includes/footer.php"; ?>

</body>
</html>
