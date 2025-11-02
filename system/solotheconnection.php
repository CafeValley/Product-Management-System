<?php
// Harden session cookies
if (PHP_SAPI !== 'cli') {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'samesite' => 'Strict'
    ]);
}
session_start();
if (session_id() == "") {
    echo "Nothing works!";
    exit();
}
ob_start();

date_default_timezone_set("Africa/Khartoum");

// ============================================================
// SYSTEM CONFIGURATION - Customize these values for your system
// ============================================================

// Global system display name - Change this to customize your system name

$SYSTEM_NAME = 'Sells System Name';
// Database configuration

if (isset($_SESSION['suser_name']))
    $suser_name = $_SESSION['suser_name'];
if (isset($_SESSION['utype']))
    $stype = $_SESSION['utype'];

////$today = date("d/m/y",$today); in this convert !
$hostname = '127.0.0.1';
$dbusername = 'root';
//$dbpassword = 'rootroot';
$dbpassword = 'oracleoracle';
//$dbpassword = 'HellFallAbdb';
$dbname = 'hellfadb';
$today = date("Y-m-d");
$todayClock = date("H:i:s");

//here to set the date , with the correct format
//$today = "2017-12-14";

list($Tyear, $Tmonth, $Tday) = explode("-", $today);
list($Thour, $Tmin, $Tsec) = explode(":", $todayClock);


$link = new mysqli("$hostname", "$dbusername", "$dbpassword", "$dbname");
if (mysqli_connect_errno()) {
    die("MySQL connection failed: " . mysqli_connect_error());
}

// Throw mysqli errors as exceptions for safer handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
mysqli_query($link, "SET NAMES utf8");

                ?>
