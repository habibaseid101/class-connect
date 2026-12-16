
<?php
require "config/database.php";

$result = $conn->query(
    "SELECT * FROM courses ORDER BY id DESC"
);

include "includes/header.php";
?>

<main>
    <section class="page-heading">
        <p>ACADEMIC RESOURCES</p>
        <h1>Courses & Learning Materials</h1>
        <span>Explore your courses and access useful study materials.</span>
    </section>

    <section class="course-section">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($course = $result->fetch_assoc()): ?>

                <div class="course-card">

                    <h2>
                        <?php echo htmlspecialchars($course["title"]); ?>
                    </h2>

                    <p>
                        <?php echo htmlspecialchars($course["description"] ?? ""); ?>
                    </p>

                    <?php if (!empty($course["material_file"])): ?>

                        <a href="<?php echo htmlspecialchars($course["material_file"]); ?>"
                           download>
                            Download Materials
                        </a>

                    <?php else: ?>

                        <p>Study materials are not available yet.</p>

                    <?php endif; ?>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No courses have been published yet.</p>

        <?php endif; ?>

    </section>
</main>

<?php include "includes/footer.php"; ?>
</body>
</html>
