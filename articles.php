
<?php
require "config/database.php";

$result = $conn->query(
    "SELECT * FROM articles ORDER BY id DESC"
);

include "includes/header.php";
?>

<main>

    <section class="page-heading">
        <p>KNOWLEDGE & LEARNING</p>
        <h1>Educational Articles</h1>
        <span>Discover ideas, knowledge and useful learning resources.</span>
    </section>

    <section class="article-section">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($article = $result->fetch_assoc()): ?>

                <article class="article-card">

                    <span class="article-category">
                        Educational Article
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($article["title"]); ?>
                    </h2>

                    <p>
                        <?php echo nl2br(
                            htmlspecialchars($article["content"])
                        ); ?>
                    </p>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No educational articles have been published yet.</p>

        <?php endif; ?>

    </section>

</main>

<?php include "includes/footer.php"; ?>

</body>
</html>
