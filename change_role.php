<?php
require_once 'helpers.php';
require_role('superadmin');
if($_SERVER['REQUEST_METHOD'] !== 'POST') die('Invalid');
$user_id = intval($_POST['user_id'] ?? 0);
$new = $_POST['role'] ?? '';
if(!$user_id || !in_array($new,['user','admin','superadmin'])) die('Invalid');
$db = db_connect();
$stmt = $db->prepare('UPDATE users SET role = ? WHERE id = ?');
$stmt->bind_param('si',$new,$user_id); $stmt->execute();
flash('success','Role diubah');
header('Location: superadmin_users.php'); exit;
