<?php
session_start();

/* ---------- DATABASE CONFIG ---------- */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "user_dbs";   // change if needed

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- HANDLE REGISTER ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    /* Basic validation */
    if ($password !== $confirm) {
        header("Location: index.html");
        exit();
    }

    /* Check if user exists */
    $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: index.html");
        exit();
    }

    /* Hash password */
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    /* Insert user */
    $insert = $conn->prepare(
        "INSERT INTO users (fullname, email, username, password)
         VALUES (?, ?, ?, ?)"
    );
    $insert->bind_param("ssss", $fullname, $email, $username, $hashed);

    if ($insert->execute()) {
        $_SESSION['success'] = "Account created successfully!";
        header("Location: index.html");
        exit();
    } else {
        header("Location: index.html");
        exit();
    }
}
?>


    