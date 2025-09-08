<?php
session_start();

// Koneksi ke database
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "proyek_login";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

// Menyiapkan dan menjalankan query untuk mengambil data pengguna
$sql = "SELECT password FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($hashed_password_from_db);
$stmt->fetch();

// Memeriksa apakah pengguna ditemukan dan password cocok
if ($stmt->num_rows > 0 && password_verify($password, $hashed_password_from_db)) {
    // Login berhasil
    $_SESSION['username'] = $username;
    header('Location: welcome.php');
    exit;
} else {
    // Login gagal
    header('Location: login.html?error=1');
    exit;
}

$stmt->close();
$conn->close();
?>