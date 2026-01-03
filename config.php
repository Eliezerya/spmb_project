<?php
// config.php
session_start();

define('DB_HOST','127.0.0.1');
define('DB_NAME','spmb_db');
define('DB_USER','root');
define('DB_PASS',''); // sesuaikan jika perlu

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('BASE_URL','http://localhost/spmb'); // sesuaikan jika perlu

function db_connect(){
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if($mysqli->connect_error) die('DB Connect Error: '.$mysqli->connect_error);
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
