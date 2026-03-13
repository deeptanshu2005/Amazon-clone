<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm)) {
        die("All fields are required.");
    }

    if ($password !== $confirm) {
        die("Passwords do not match.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check existing user
    $stmt = $conn->prepare("SELECT id FROM `user` WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Username or email already exists.");
    }

    // Insert user
    $stmt = $conn->prepare(
        "INSERT INTO `user` (fullname, email, username, password) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

    if ($stmt->execute()) {
        header("Location: index.php?registered=1");
        exit();
    } else {
        die("Registration failed.");
    }
}
?>
