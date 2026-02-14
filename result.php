<?php
session_start();
include "../config/db.php";

/* ================================
   CEK LOGIN SISWA
================================ */
if (
  !isset($_SESSION['user']) ||
  !is_array($_SESSION['user']) ||
  $_SESSION['user']['role'] !== "siswa"
){
  header("Location: ../auth/login.php");
  exit;
}

/* ================================
   AMBIL TOKEN QR
================================ */
$token = $_GET['token'] ?? '';

if(empty($token)){
  $_SESSION['absen_status'] = "error";
  $_SESSION['absen_msg'] = "QR tidak terbaca";
  header("Location: sukses.php");
  exit;
}

/* ================================
   VALIDASI QR HARI INI
================================ */
$q = $db->prepare("
  SELECT * FROM qr_absen
  WHERE token = ?
  AND tanggal = CURDATE()
");
$q->execute([$token]);

if($q->rowCount() == 0){
  $_SESSION['absen_status'] = "error";
  $_SESSION['absen_msg'] = "QR tidak valid atau sudah expired";
  header("Location: sukses.php");
  exit;
}

/* ================================
   CEK SUDAH ABSEN
================================ */
$user_id = $_SESSION['user']['id'];

$cek = $db->prepare("
  SELECT id FROM absensi
  WHERE user_id=? AND tanggal=CURDATE()
");
$cek->execute([$user_id]);

if($cek->rowCount() > 0){
  $_SESSION['absen_status'] = "error";
  $_SESSION['absen_msg'] = "Kamu sudah absen hari ini";
  header("Location: sukses.php");
  exit;
}

/* ================================
   SIMPAN KE DATABASE
================================ */
$jam = date("H:i:s");
$tanggal = date("Y-m-d");

$db->prepare("
  INSERT INTO absensi (user_id,tanggal,jam,status)
  VALUES (?,?,?,?)
")->execute([
  $user_id,
  $tanggal,
  $jam,
  "Hadir"
]);

/* ================================
   KIRIM KE GOOGLE SHEET
================================ */
$sheet_url = "https://script.google.com/macros/s/AKfycbyUfLC9-W1mm4fkCLlgqlOPi22v98xbkIICphvtAQC3o7mD2JvBexDEVe81d0hJioM/exec";

$data = [
  "tanggal"    => $tanggal,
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

$response = curl_exec($ch);
curl_close($ch);

/* Optional log debug */
file_put_contents(__DIR__."/gsheet_log.txt", $response.PHP_EOL, FILE_APPEND);

/* ================================
   SET SUCCESS SESSION
================================ */
$_SESSION['absen_status'] = "success";
$_SESSION['absen_jam'] = $jam;
$_SESSION['absen_ket'] = "Hadir";

/* ================================
   REDIRECT KE HALAMAN SUKSES
================================ */
header("Location: sukses.php");
exit;
