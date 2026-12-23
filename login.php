<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header('Location: dashboard.php');
        exit;

    } else {
        $message = "Wrong email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <form method="POST">

        <input type="email" name="email" placeholder="Your Email" required>
        <br><br>

        <input type="password" name="password" placeholder="Your Password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>