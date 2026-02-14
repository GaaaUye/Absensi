<?php
require "../vendor/autoload.php";
include "../config/db.php";
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$s=new Spreadsheet();
$sh=$s->getActiveSheet();
$sh->fromArray(['Nama','Tanggal','Mapel','Status'],NULL,'A1');
$d=$db->query("SELECT u.username,a.tanggal,a.mapel,a.keterangan FROM absensi a JOIN users u ON a.user_id=u.id WHERE a.tanggal=CURDATE()");
$r=2; foreach($d as $x){$sh->fromArray([$x['username'],$x['tanggal'],$x['mapel'],$x['keterangan']],NULL,"A$r");$r++;}
$f="Absensi_".date("Ymd").".xlsx";
(new Xlsx($s))->save($f);
header("Location:$f");
?>