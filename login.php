
<?php
session_start();

require "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT id, username, password FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin["password"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Incorrect username or password.";
        }

    } else {
        $error = "Incorrect username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Connect | Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="login-container">

        <div class="login-box">

            <h1>Admin Login</h1>
            <p>Access the Class Connect administration panel.</p>

            <?php if ($error != ""): ?>
                <p class="login-error">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="">

                <label>Username</label>
                <input type="text" name="username"
                       placeholder="Enter username" required>

                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Enter password" required>

                <button type="submit">Login</button>

            </form>

            <a href="index.php">Back to Home</a>

        </div>

    </div>

</body>
</html>
