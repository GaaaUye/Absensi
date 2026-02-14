<?php
session_start();
if(isset($_SESSION['user'])){
 header("Location:dashboard/".$_SESSION['user']['role'].".php");
}else{
 header("Location:auth/login.php");
}
?>