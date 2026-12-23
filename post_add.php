<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $body = trim($_POST['body']);

    if ($title != '' && $body != '') {

        $stmt = $pdo->prepare("
            INSERT INTO posts (user_id, title, body)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $_SESSION['user_id'],
            $title,
            $body
        ]);

        header('Location: blog.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
</head>
<body>

<h1>New Post</h1>

<form method="POST">

    <input type="text" name="title" placeholder="Post Title" required>

    <br><br>

    <textarea name="body" placeholder="Write your post..." required></textarea>

    <br><br>

    <button type="submit">Add Post</button>

</form>

<a href="blog.php">Back to Blog</a>

</body>
</html>