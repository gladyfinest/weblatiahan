<?php
// Koneksi ke database
$servername = "localhost";
$username_db = "root"; // Username default XAMPP
$password_db = ""; // Password default XAMPP
$dbname = "proyek_login"; // Nama database yang sudah Anda buat

// Membuat koneksi
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Hash password untuk keamanan
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Menyiapkan dan menjalankan query untuk memasukkan data
$sql = "INSERT INTO data_user(nama_depan,nama_belakang,user_name,email,pasword) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "Akun berhasil dibuat. <a href='login.html'>Kembali ke halaman login</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>