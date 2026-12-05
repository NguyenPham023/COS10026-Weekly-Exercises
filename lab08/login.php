<?php include 'header.inc'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab08-PhuongNguyen</title>
</head>

<body>
    <form method="post" action="process.php">
        <div>
            <label for="username">Username:</label>
            <input type="text" name="username" required><br>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" required><br>
        </div>
        <!-- Hidden attributes -->
        <input type="hidden" name="token" value="abc123">
        <input type="submit" value="Login">
    </form>

</body>

</html>

<?php include 'footer.inc'; ?>