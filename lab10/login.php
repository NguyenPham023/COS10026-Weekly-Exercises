<?php
session_start();
require_once "settings.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    if (!$conn) {
        $error = "Unable to connect to the database.";
    } else {
        $statement = mysqli_prepare(
            $conn,
            "SELECT username FROM user WHERE username = ? AND password = ?"
        );
        mysqli_stmt_bind_param($statement, "ss", $username, $password);
        mysqli_stmt_execute($statement);
        mysqli_stmt_store_result($statement);

        if (mysqli_stmt_num_rows($statement) === 1) {
            $_SESSION["username"] = $username;
            mysqli_stmt_close($statement);
            mysqli_close($conn);
            header("Location: profile.php");
            exit();
        }

        mysqli_stmt_close($statement);
        mysqli_close($conn);
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10 - Login</title>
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
</body>

</html>
