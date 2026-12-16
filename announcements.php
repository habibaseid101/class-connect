
<?php
require "config/database.php";

$result = $conn->query(
    "SELECT * FROM announcements ORDER BY id DESC"
);

include "includes/header.php";
?>

<main>

    <section class="page-heading">
        <p>STAY INFORMED</p>
        <h1>Announcements & News</h1>
        <span>Stay updated with important academic information.</span>
    </section>

    <section class="announcement-section">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($announcement = $result->fetch_assoc()): ?>

                <article class="announcement-card">

                    <span class="announcement-label">
                        Academic News
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($announcement["title"]); ?>
                    </h2>

                    <p>
                        <?php echo nl2br(
                            htmlspecialchars($announcement["content"])
                        ); ?>
                    </p>

                    <small>Posted by Administration</small>

                    <br>

                    <small>
                        <?php echo htmlspecialchars(
                            $announcement["created_at"]
                        ); ?>
                    </small>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No announcements have been published yet.</p>

        <?php endif; ?>

    </section>

</main>

<?php include "includes/footer.php"; ?>

</body>
</html>
