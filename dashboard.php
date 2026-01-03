<?php
require_once 'helpers.php';
require_login();
$role = $_SESSION['user_role'];
if($role === 'user') header('Location: user_dashboard.php');
elseif($role === 'admin') header('Location: admin_dashboard.php');
elseif($role === 'superadmin') header('Location: superadmin_users.php');
else die('Unknown role');
