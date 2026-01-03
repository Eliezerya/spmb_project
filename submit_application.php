<?php
require_once 'helpers.php';
require_role('user');
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: apply.php'); exit;
}
$db = db_connect();
$full = trim($_POST['full_name'] ?? '');
$birth = $_POST['birthdate'] ?? null;
$program = trim($_POST['program'] ?? '');

if(!$full){ flash('error','Nama lengkap wajib'); header('Location: apply.php'); exit; }

// handle uploads
if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
$ktp = handle_upload('doc_ktp','ktp');
$kk = handle_upload('doc_kk','kk');
$other = handle_upload('doc_other','oth');

$ins = $db->prepare('INSERT INTO applicants (user_id, full_name, birthdate, program, doc_ktp, doc_kk, doc_other) VALUES (?,?,?,?,?,?,?)');
$ins->bind_param('issssss', $_SESSION['user_id'], $full, $birth, $program, $ktp, $kk, $other);
if($ins->execute()){
    flash('success','Pendaftaran berhasil dikirim. Tunggu verifikasi.');
    header('Location: dashboard.php'); exit;
} else {
    flash('error','Gagal menyimpan pendaftaran.');
    header('Location: apply.php'); exit;
}
