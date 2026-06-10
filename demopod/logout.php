<?
session_start();
unset($_SESSION['user']);
unset($_SESSION['msg']);
unset($_SESSION['msg2']);
header('Location: index.php');
?>