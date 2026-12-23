<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h1>Welcome <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>

    <h2>Dashboard</h2>

    <a href="users.php">Users</a>
    <br><br>

    <a href="blog.php">Blog</a>
    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>