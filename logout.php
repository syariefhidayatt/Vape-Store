<?php
// memulai session
session_start();
// menghapus session
session_destroy();
// redirect ke halaman login
header("Location: login.php");
?>
