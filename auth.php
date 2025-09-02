<?php require_once __DIR__.'/config.php'; function require_login(){ if(empty($_SESSION['user'])){ header('Location: login.php'); exit; } } ?>
