<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && $password === $user['password']) { // Plaintext password check (consider hashing for security)
            $_SESSION['admin'] = $user['username'];
			$_SESSION['Id'] = $user['Id'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
			header("Location: dashboard.php?msg=$error");
            exit();
        }
    } catch (PDOException $e) {
        $error = 'Something went wrong: ' . $e->getMessage();
    }
}
?>