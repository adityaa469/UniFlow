
<?php
session_start();

require_once __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $identifier = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Login using username or email
    $sql = "SELECT id, name, username, email, password, role
            FROM users
            WHERE username = ? OR email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            $redirects = [
                "super_admin" => "../superadmin/dashboard.php",
                "admin"       => "../admin/index.php",
                "teacher"     => "../teacher/index.php",
                "student"     => "../student/index.php",
            ];

            header("Location: " . ($redirects[$user["role"]] ?? "../index.php"));
            exit();

        } else {
            $error = "Invalid username/email or password.";
        }

    } else {
        $error = "Invalid username/email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - UniFlow</title>

    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

    <main class="auth-container">

        <div class="auth-card">

            <div class="brand">
                <svg class="brand-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 2.5 7.5 12 12l9.5-4.5L12 3Z"></path>
                    <path d="M5.5 9.5v5.8c1.7 1.6 3.9 2.4 6.5 2.4s4.8-.8 6.5-2.4V9.5L12 12l-6.5-2.5Z"></path>
                    <path d="M21.5 7.5V14"></path>
                </svg>
                <span>Uniflow</span>
            </div>

            <h1>Welcome back</h1>

            <p class="subtitle">
                Log in to your Kathmandu University portal.
            </p>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET["registered"])): ?>
                <div class="success-message">
                    Registration successful! Please log in.
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">

                    <label for="username">Username or Email</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username or email"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button type="submit" class="auth-button">
                    Log in
                </button>

            </form>

            <a href="#" class="forgot-link">
                Forgot password?
            </a>

        </div>

    </main>

</body>
</html>
