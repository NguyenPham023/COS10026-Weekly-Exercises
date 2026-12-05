<?php
session_start();
require_once "settings.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Username and password are required.";
    } else {
        $conn = mysqli_connect($host, $user, $pwd, $sql_db);
        if (!$conn) {
            $error = "Unable to connect to the database.";
        } else {
            $statement = mysqli_prepare(
                $conn,
                "SELECT username, password FROM users WHERE username = ?"
            );
            mysqli_stmt_bind_param($statement, "s", $username);
            mysqli_stmt_execute($statement);
            $result = mysqli_stmt_get_result($statement);
            $userRecord = mysqli_fetch_assoc($result);

            if (
                $userRecord &&
                password_verify($password, $userRecord["password"])
            ) {
                session_regenerate_id(true);
                $_SESSION["username"] = $userRecord["username"];
                mysqli_stmt_close($statement);
                mysqli_close($conn);
                header("Location: welcome.php");
                exit();
            }

            mysqli_stmt_close($statement);
            mysqli_close($conn);
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 11 - Login</title>
</head>

<body>
    <h1>Login</h1>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required
            value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>">
        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br><br>

        <input type="submit" value="Login">
    </form>

    <p><a href="signup.php">Create an account</a></p>
</body>

</html>
