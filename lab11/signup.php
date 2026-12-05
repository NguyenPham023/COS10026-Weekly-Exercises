<?php
require_once "settings.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim(filter_var($_POST["username"] ?? "", FILTER_UNSAFE_RAW));
    $username = filter_var($username, FILTER_SANITIZE_SPECIAL_CHARS);

    $email = trim(filter_var($_POST["email"] ?? "", FILTER_SANITIZE_EMAIL));
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $password === "") {
        $error = "Username, password, and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $conn = mysqli_connect($host, $user, $pwd, $sql_db);
        if (!$conn) {
            $error = "Unable to connect to the database.";
        } else {
            $check = mysqli_prepare(
                $conn,
                "SELECT user_id FROM users WHERE username = ? OR email = ?"
            );
            mysqli_stmt_bind_param($check, "ss", $username, $email);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                $error = "That username or email is already registered.";
                mysqli_stmt_close($check);
            } else {
                mysqli_stmt_close($check);

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $statement = mysqli_prepare(
                    $conn,
                    "INSERT INTO users (username, password, email) VALUES (?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $statement,
                    "sss",
                    $username,
                    $hashedPassword,
                    $email
                );

                if (mysqli_stmt_execute($statement)) {
                    $success = "Signup successful. You can now log in.";
                } else {
                    $error = "Unable to create the account.";
                }
                mysqli_stmt_close($statement);
            }

            mysqli_close($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 11 - Signup</title>
</head>

<body>
    <h1>Create an Account</h1>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <p style="color: green;"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form action="signup.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required
            value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>">
        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required
            value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>">
        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br><br>

        <input type="submit" value="Sign Up">
    </form>

    <p><a href="login.php">Already have an account? Log in</a></p>
</body>

</html>
