<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="siswa"){
  die("Akses ditolak");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Scan Absensi</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<script src="https://unpkg.com/html5-qrcode"></script>

<style>
body{
  margin:0;
  font-family:Poppins;
  background:linear-gradient(135deg,#141e30,#243b55);
  color:white;
}
.wrap{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:20px;
}
.card{
  width:100%;
  max-width:420px;
  background:rgba(255,255,255,.15);
  backdrop-filter:blur(14px);
  border-radius:20px;
  padding:25px;
  text-align:center;
}
#reader{
  width:100%;
  border-radius:15px;
  overflow:hidden;
}
.info{
  margin-top:15px;
  font-size:14px;
  opacity:.8;
}
</style>
</head>
<body>

<div class="wrap">
  <div class="card">
    <h2>Scan QR Absensi</h2>
    <div id="reader"></div>
    <div class="info">Arahkan kamera ke QR dari guru</div>
  </div>
</div>

<script>
const scanner = new Html5QrcodeScanner(
  "reader",
  { fps: 10, qrbox: 250 },
  false
);

scanner.render(onScanSuccess);

function onScanSuccess(decodedText){
  scanner.clear().then(()=>{
    window.location.href = "../scan/scan.php?token=" + decodedText;
  });
}
</script>

</body>
</html>
