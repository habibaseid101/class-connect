
<?php
require "config/database.php";

$result = $conn->query(
    "SELECT * FROM gallery ORDER BY id DESC"
);

include "includes/header.php";
?>

<main>

    <section class="page-heading">
        <p>OUR MEMORIES</p>
        <h1>Photo Gallery</h1>
        <span>Explore moments from our academic and student community.</span>
    </section>

    <section class="gallery-section">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($photo = $result->fetch_assoc()): ?>

                <div class="gallery-card">

                    <img
                        src="<?php echo htmlspecialchars($photo["image_path"]); ?>"
                        alt="<?php echo htmlspecialchars(
                            $photo["title"] ?? "Student community photo"
                        ); ?>"
                        class="gallery-image"
                    >

                    <h3>
                        <?php echo htmlspecialchars(
                            $photo["title"] ?? "Gallery Photo"
                        ); ?>
                    </h3>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No photos have been uploaded yet.</p>

        <?php endif; ?>

    </section>

</main>

<?php include "includes/footer.php"; ?>

</body>
</html>
