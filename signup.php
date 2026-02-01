<?php
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password) || strlen($password) < 6) {
        $error = "Invalid email or password";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");

        try {
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword
            ]);
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "Invalid email or password";
        }
    }
}
?>

<form method="post">
    <input type="email" name="email" required placeholder="Email">
    <input type="password" name="password" required placeholder="Password (min 6 chars)">
    <button type="submit">Sign Up</button>
    <p><?= htmlspecialchars($error) ?></p>
</form>