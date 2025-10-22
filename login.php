<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Cek data user di database
  $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Cocokkan password (kalau pakai hash)
    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $row['username'];
      header("Location: home.php");
      exit();
    } else {
      echo "<script>alert('Password salah!'); window.location='index.html';</script>";
    }
  } else {
    echo "<script>alert('Username tidak ditemukan!'); window.location='index.html';</script>";
  }
}
?>
