<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-center p-5">

  <div class="container mt-5">
    <h2>Selamat datang, <span class="text-primary"><?= $_SESSION['username']; ?></span>!</h2>
    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
  </div>

</body>
</html>
