<?php
session_start();
if (isset($_SESSION['user'])) {
    // echo "Welcome, " . $_SESSION['user'];
} else {
    header('Location: login.html');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Welcome</title>
</head>

<body>
    <?php include 'header.inc'; ?>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
    <?php include 'footer.inc'; ?>
</body>

</html>