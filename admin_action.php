<?php
require_once 'helpers.php';
require_role('admin');
if($_SERVER['REQUEST_METHOD'] !== 'POST') die('Invalid');
$app_id = intval($_POST['app_id'] ?? 0);
$action = $_POST['action'] ?? '';
if(!$app_id) die('Missing');

$db = db_connect();
if($action === 'accept'){
    $stmt = $db->prepare('UPDATE applicants SET status = ? WHERE id = ?');
    $status = 'accepted'; $stmt->bind_param('si', $status, $app_id); $stmt->execute();
    flash('success','Applicant diterima');
} elseif($action === 'reject'){
    $stmt = $db->prepare('UPDATE applicants SET status = ? WHERE id = ?');
    $status = 'rejected'; $stmt->bind_param('si', $status, $app_id); $stmt->execute();
    flash('success','Applicant ditolak');
}
header('Location: admin_dashboard.php'); exit;
