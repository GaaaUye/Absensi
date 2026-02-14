<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$sheet_url = "https://script.google.com/macros/s/AKfycby7KOeK4bZYWeYbNgId96dqptJ8Z9lFB0c2k5LZ65tCGF9mr-XRX8tl4Gq3Z6pe9VVLhA/exec";

$data = [
  "tanggal"    => date("Y-m-d"),
  "jam"        => date("H:i:s"),
  "nama"       => "TEST USER",
  "status"     => "Hadir",
  "keterangan" => "Test Kirim"
];

$ch = curl_init($sheet_url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // 🔥 INI YANG PENTING
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if($response === false){
    echo "CURL ERROR: " . curl_error($ch);
} else {
    echo "RESPONSE: ";
    var_dump($response);
}

curl_close($ch);
