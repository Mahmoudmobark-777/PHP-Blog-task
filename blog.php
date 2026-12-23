<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT posts.*, users.name AS author
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");

$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog</title>
</head>
<body>

<h1>Blog Posts</h1>

<a href="post_add.php">+ New Post</a> |
<a href="dashboard.php">Dashboard</a>

<hr>

<?php if (!$posts): ?>
    <p>No posts found.</p>
<?php endif; ?>

<?php foreach ($posts as $post): ?>

    <div style="border:1px solid black; padding:15px; margin:15px;">

        <h2><?= htmlspecialchars($post['title']) ?></h2>

        <p>
            By <?= htmlspecialchars($post['author']) ?>
            on <?= htmlspecialchars($post['created_at']) ?>
        </p>

        <p>
            <?= htmlspecialchars(mb_substr($post['body'], 0, 150)) ?>
            <?php if (mb_strlen($post['body']) > 150): ?>
                ...
            <?php endif; ?>
        </p>

    </div>

<?php endforeach; ?>

</body>
</html>