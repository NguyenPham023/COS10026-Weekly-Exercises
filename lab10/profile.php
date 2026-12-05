<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

require_once "settings.php";

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    exit("Unable to connect to the database.");
}

$username = $_SESSION["username"];
$statement = mysqli_prepare($conn, "SELECT username, email FROM user WHERE username = ?");
mysqli_stmt_bind_param($statement, "s", $username);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$profile = mysqli_fetch_assoc($result);

mysqli_stmt_close($statement);
mysqli_close($conn);

if (!$profile) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10 - Profile</title>
</head>

<body>
    <h1>My Profile</h1>

    <?php if (isset($_GET["updated"])): ?>
        <p style="color: green;">Profile updated successfully.</p>
    <?php endif; ?>

    <p><strong>Username:</strong>
        <?php echo htmlspecialchars($profile["username"]); ?>
    </p>
    <p><strong>Email:</strong>
        <?php echo htmlspecialchars($profile["email"]); ?>
    </p>

    <h2>Edit Profile</h2>
    <form action="update_profile.php" method="post">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required
            value="<?php echo htmlspecialchars($profile["email"]); ?>">
        <input type="submit" value="Update Email">
    </form>
</body>

</html>
