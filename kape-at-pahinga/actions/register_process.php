<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password) || empty($confirm)) {
        header("Location: ../register.php?error=Please fill in all fields.");
        exit();
    }

    if (strlen($username) < 3) {
        header("Location: ../register.php?error=Username must be at least 3 characters.");
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: ../register.php?error=Password must be at least 6 characters.");
        exit();
    }

    if ($password !== $confirm) {
        header("Location: ../register.php?error=Passwords do not match.");
        exit();
    }

    try {
        // Check if username is already taken
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
        $stmt->execute(['u' => $username]);
        if ($stmt->fetch()) {
            header("Location: ../register.php?error=Username is already taken.");
            exit();
        }

        // Save new user with hashed password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:u, :p, 'staff')");
        $insert->execute([
            'u' => $username,
            'p' => $hashed
        ]);

        header("Location: ../index.php?registered=1");
        exit();
    } catch (PDOException $e) {
        header("Location: ../register.php?error=Database error occurred.");
        exit();
    }
}

header("Location: ../register.php");
exit();
?>
