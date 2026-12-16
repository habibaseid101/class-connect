
<?php
require "config/database.php";

$result = $conn->query(
    "SELECT * FROM events ORDER BY event_date ASC, id DESC"
);

include "includes/header.php";
?>

<main>

    <section class="page-heading">
        <p>STUDENT COMMUNITY</p>
        <h1>Events & Festivals</h1>
        <span>Discover academic events, celebrations and student activities.</span>
    </section>

    <section class="event-section">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($event = $result->fetch_assoc()): ?>

                <article class="event-card">

                    <div class="event-icon">🎉</div>

                    <h2>
                        <?php echo htmlspecialchars($event["title"]); ?>
                    </h2>

                    <p>
                        <?php echo nl2br(
                            htmlspecialchars($event["description"] ?? "")
                        ); ?>
                    </p>

                    <?php if (!empty($event["event_date"])): ?>
                        <span>
                            Event Date:
                            <?php
                            echo htmlspecialchars(
                                date("F j, Y", strtotime($event["event_date"]))
                            );
                            ?>
                        </span>
                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No events have been published yet.</p>

        <?php endif; ?>

    </section>

</main>

<?php include "includes/footer.php"; ?>

</body>
</html>
