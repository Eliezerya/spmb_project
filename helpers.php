<?php
// helpers.php (include setelah config)
require_once 'config.php';

function is_logged_in(){
    return isset($_SESSION['user_id']);
}

function current_user(){
    if(!is_logged_in()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}

function require_login(){
    if(!is_logged_in()){
        header('Location: login.php'); exit;
    }
}

function require_role($role){
    require_login();
    if($_SESSION['user_role'] !== $role){
        die('Access denied.');
    }
}

function require_any_role(array $roles){
    require_login();
    if(!in_array($_SESSION['user_role'], $roles)){
        die('Access denied.');
    }
}

function flash($key, $msg = null){
    if($msg === null){
        if(isset($_SESSION['flash'][$key])){
            $m = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $m;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $msg;
}

function esc($s){
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// simple file upload helper
function handle_upload($file_field, $prefix = 'doc'){
    if(!isset($_FILES[$file_field])) return null;
    $f = $_FILES[$file_field];
    if($f['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg','image/png','application/pdf'];
    if(!in_array($f['type'], $allowed)) return null;
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $name = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = UPLOAD_DIR . $name;
    if(!move_uploaded_file($f['tmp_name'], $dest)) return null;
    return $name;
}
