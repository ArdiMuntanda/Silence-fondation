<?php 
 session_start();
 $_SESSION['silence_fondation'] =array();
 session_destroy();
 header('location: index.php');
 ?>