<?php
file_put_contents(__DIR__."/TEST_SCAN_MASUK.txt", "SCAN TERPANGGIL\n", FILE_APPEND);

session_start();
date_default_timezone_set('Asia/Jakarta');
include "../config/db.php";


/* ===============================
   CEK LOGIN SISWA
================================ */
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!="siswa"){
  header("Location: ../auth/login.php");
  exit;
}

/* ===============================
   AMBIL TOKEN
================================ */
$token = $_GET['token'] ?? '';

if(!$token){
  $_SESSION['absen_status']="error";
  $_SESSION['absen_msg']="QR tidak terbaca";
  header("Location: result.php");
  exit;
}

/* ===============================
   VALIDASI QR (TANPA BUG TANGGAL)
================================ */
$q = $db->prepare("SELECT * FROM qr_absen WHERE token=?");
$q->execute([$token]);

if($q->rowCount()==0){
  $_SESSION['absen_status']="error";
  $_SESSION['absen_msg']="QR tidak valid";
  header("Location: result.php");
  exit;
}

$user_id = $_SESSION['user']['id'];

/* ===============================
   CEK SUDAH ABSEN
================================ */
$q = $db->prepare("
  SELECT * FROM qr_absen 
  WHERE token=? AND tanggal=CURDATE()
");
$q->execute([$token]);

if($q->rowCount()==0){
  $_SESSION['absen_status']="error";
  $_SESSION['absen_msg']="QR sudah expired atau tidak valid";
  header("Location: result.php");
  exit;
}


$jam = date("H:i:s");

/* ===============================
   SIMPAN DATABASE
================================ */
$db->prepare(
 "INSERT INTO absensi (user_id,tanggal,jam,status,mapel,keterangan)
  VALUES (?,?,?,?,?,?)"
)->execute([
 $user_id,
 date("Y-m-d"),
 $jam,
 "Hadir",
 "-",
 "Hadir"
]);

/* ===============================
   KIRIM KE GOOGLE SHEET
================================ */
$sheet_url = "https://script.google.com/macros/s/AKfycby7KOeK4bZYWeYbNgId96dqptJ8Z9lFB0c2k5LZ65tCGF9mr-XRX8tl4Gq3Z6pe9VVLhA/exec";

$data = [
  "tanggal"    => date("Y-m-d"),
  "jam"        => $jam,
  "nama"       => $_SESSION['user']['nama'] ?? $_SESSION['user']['username'],
  "status"     => "Hadir",
  "keterangan" => "Scan QR"
];

$ch = curl_init($sheet_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
curl_close($ch);

/* DEBUG LOG */
file_put_contents(__DIR__."/gsheet_log.txt", $response.PHP_EOL, FILE_APPEND);

/* ===============================
   SET SESSION & REDIRECT
================================ */
$_SESSION['absen_status']="success";
$_SESSION['absen_jam']=$jam;
$_SESSION['absen_ket']="Hadir";

header("Location: result.php");
exit;
