<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{
 background:#0f172a;
 color:white;
 font-family:Poppins,sans-serif;
 text-align:center;
}
.card{
 background:#1e293b;
 margin:40px;
 padding:30px;
 border-radius:16px;
}
</style>
</head>
<body>
<div class="card">
<h2>Absensi Berhasil ✅</h2>
<p>Terima kasih, <?= $_SESSION['user']['username'] ?></p>
</div>
</body>
</html>
