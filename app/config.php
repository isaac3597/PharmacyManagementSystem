<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Africa/Nairobi');
define('APP_NAME', 'MediStock Pharmacy');
define('BASE_URL', '/PharmacyManagementSystem/public');
$host = '127.0.0.1'; $db = 'pharmacy_management'; $user = 'root'; $pass = '';
try {
  $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
  ]);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
  $pdo->exec("USE `$db`");
} catch (PDOException $e) { http_response_code(500); exit("Database connection failed. Check app/config.php and start MySQL. ".$e->getMessage()); }
require_once __DIR__.'/functions.php';
