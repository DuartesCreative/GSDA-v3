<?php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'carros_db';
$conn = new mysqli($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
if ($conn->connect_error) die("Erro conexão: ".$conn->connect_error);
$conn->set_charset('utf8mb4');
if (session_status() === PHP_SESSION_NONE) session_start();
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(){ if($_SERVER['REQUEST_METHOD']==='POST'){ if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'',$_POST['csrf'])){ http_response_code(403); die('CSRF inválido'); } } }
?>
