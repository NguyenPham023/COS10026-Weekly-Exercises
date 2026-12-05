<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: profile.php");
    exit();
}

$email = trim($_POST["email"] ?? "");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.");
}

require_once "settings.php";

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    exit("Unable to connect to the database.");
}

$username = $_SESSION["username"];
$statement = mysqli_prepare($conn, "UPDATE user SET email = ? WHERE username = ?");
mysqli_stmt_bind_param($statement, "ss", $email, $username);

if (!mysqli_stmt_execute($statement)) {
    mysqli_stmt_close($statement);
    mysqli_close($conn);
    exit("Unable to update the profile.");
}

mysqli_stmt_close($statement);
mysqli_close($conn);

header("Location: profile.php?updated=1");
exit();
