<?php
session_start();
include "../config/db.php";

/* ============================
   CEK LOGIN GURU
============================ */
if(
  !isset($_SESSION['user']) ||
  $_SESSION['user']['role'] !== "guru"
){
  header("Location: ../auth/login.php");
  exit;
}

/* ============================
   GENERATE QR HARI INI
============================ */
$tanggal = date("Y-m-d");

$cekQR = $db->prepare("SELECT * FROM qr_absen WHERE tanggal=?");
$cekQR->execute([$tanggal]);
$dataQR = $cekQR->fetch();

if(!$dataQR){
    $token = bin2hex(random_bytes(8));
    $db->prepare("INSERT INTO qr_absen (token,tanggal) VALUES (?,?)")
       ->execute([$token,$tanggal]);
}else{
    $token = $dataQR['token'];
}


/* ============================
   DATA SISWA SUDAH ABSEN
============================ */
$absen = $db->prepare("
SELECT u.username, a.jam
FROM absensi a
JOIN users u ON a.user_id = u.id
WHERE a.tanggal = ?
ORDER BY a.jam ASC
");
$absen->execute([$tanggal]);
$daftarAbsen = $absen->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Guru</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:Poppins;
  background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
  color:white;
}
.container{
  max-width:900px;
  margin:auto;
  padding:20px;
}
.card{
  background:rgba(255,255,255,.12);
  backdrop-filter:blur(14px);
  border-radius:20px;
  padding:25px;
  margin-bottom:25px;
}
h2{
  margin-top:0;
}
.qr{
  text-align:center;
}
.qr img{
  width:260px;
  border-radius:15px;
  background:white;
  padding:10px;
}
button{
  margin-top:15px;
  padding:10px 18px;
  border:none;
  border-radius:10px;
  background:#00c6ff;
  color:white;
  cursor:pointer;
  font-weight:600;
}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}
table th, table td{
  padding:10px;
  text-align:left;
}
table th{
  background:rgba(255,255,255,.15);
}
table tr:nth-child(even){
  background:rgba(255,255,255,.05);
}
.logout{
  float:right;
  font-size:14px;
}
.logout a{
  color:#ff7675;
  text-decoration:none;
}
@media(max-width:600px){
  .qr img{
    width:200px;
  }
}
</style>
</head>
<body>

<div class="container">

  <div class="card">
    <div class="logout">
      <a href="../auth/logout.php">Logout</a>
    </div>
    <h2>QR Absensi Hari Ini</h2>

    <div class="qr">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= $token ?>">
      <br>
      <button onclick="location.reload()">Refresh QR</button>
    </div>
  </div>

  <div class="card">
    <h2>Siswa Sudah Absen (<?= $tanggal ?>)</h2>

    <?php if(count($daftarAbsen)>0): ?>
      <table>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Jam</th>
        </tr>
        <?php $no=1; foreach($daftarAbsen as $row): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= $row['jam'] ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p>Belum ada siswa yang absen.</p>
    <?php endif; ?>

  </div>

</div>

</body>
</html>
