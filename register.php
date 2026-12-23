<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (empty($name) || empty($email) || empty($password)) {
        $message = "All fields are required!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email!";

    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";

    } elseif ($password != $confirm) {
        $message = "Passwords do not match!";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $message = "Email already exists!";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h1>Create Account</h1>

    <form method="POST">

        <input type="text" name="name" placeholder="Your Name">
        <br><br>

        <input type="email" name="email" placeholder="Your Email">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <input type="password" name="confirm" placeholder="Confirm Password">
        <br><br>

        <button type="submit">Register</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>