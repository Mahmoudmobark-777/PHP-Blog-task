<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$q = '%' . trim($_GET['q'] ?? '') . '%';

$stmt = $pdo->prepare("
    SELECT id, name, email, created_at
    FROM users
    WHERE name LIKE ? OR email LIKE ?
    ORDER BY id DESC
");

$stmt->execute([$q, $q]);

$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>

<h1>All Users</h1>

<form method="GET">
    <input type="text" name="q" placeholder="Search users">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Created At</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= $user['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>