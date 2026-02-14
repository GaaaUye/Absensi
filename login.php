<?php
session_start();
include "../config/db.php";
if(isset($_POST['login'])){
 $q=$db->prepare("SELECT * FROM users WHERE username=? AND password=?");
 $q->execute([$_POST['username'],$_POST['password']]);
 if($u=$q->fetch()){
  $_SESSION['user']=$u;
  $_SESSION['last']=time();
  header("Location:../dashboard/".$u['role'].".php");
 } else $err="Login gagal";
}
?>
<!DOCTYPE html><html><head><title>Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:linear-gradient(135deg,#141e30,#243b55);
display:flex;justify-content:center;align-items:center;height:100vh;color:white}
.card{background:rgba(255,255,255,.15);padding:30px;border-radius:20px;
backdrop-filter:blur(15px);width:340px}
input,button{width:100%;padding:12px;margin:8px 0;border:none;border-radius:10px}
button{background:#00eaff;font-weight:600}
</style></head><body>
<div class="card"><h2>Login</h2><?=isset($err)?$err:""?>
<form method="post">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form></div></body></html>