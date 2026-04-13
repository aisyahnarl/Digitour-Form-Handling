<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $email = mysqli_real_escape_string($conn, $_POST['email']); // Tambahkan escape string untuk keamanan
    $password = $_POST['password'];

    if ($type == 'register') {
        $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (fullname, email, password, role) VALUES ('$fullname', '$email', '$hashed_password', 'User')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        // PROSES LOGIN
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            // REVISI: Samakan nama session dengan yang diminta dashboard.php
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['fullname'];
            $_SESSION['role']    = $user['role']; // Pastikan di database ada kolom 'role'

            header("Location: dashboard.php");
            exit; // Penting agar script berhenti di sini
        } else {
            // Jika salah, arahkan kembali ke login.php bukan index.php
            echo "<script>alert('Email atau Password Salah!'); window.location='login.php';</script>";
        }
    }
}
?>