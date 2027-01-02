<?php
declare(strict_types=1);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
date_default_timezone_set('Africa/Nairobi');
define('APP_NAME', 'MediStock Pharmacy');
define('BASE_URL', rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])),'/'));
$host = '127.0.0.1'; $db = 'pharmacy_management'; $user = 'root'; $pass = '';
try {
  $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
  ]);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
  $pdo->exec("USE `$db`"); $pdo->exec("SET time_zone='+03:00'");
} catch (PDOException $e) { http_response_code(500); exit("Database connection failed. Check app/config.php and start MySQL."); }
require_once __DIR__.'/functions.php';
