<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$id=(int)$_POST['id_ruangan'];$n=$conn->real_escape_string(trim($_POST['nama_ruangan']));$k=(int)$_POST['kapasitas'];$f=$conn->real_escape_string(trim($_POST['fasilitas']));
$cek=$conn->query("SELECT id_ruangan FROM m_ruangan WHERE nama_ruangan='$n' AND id_ruangan!=$id");
if($cek->num_rows>0){echo json_encode(['success'=>false,'message'=>'Nama ruangan sudah digunakan!']);exit;}
$conn->query("UPDATE m_ruangan SET nama_ruangan='$n',kapasitas=$k,fasilitas='$f' WHERE id_ruangan=$id");
echo json_encode(['success'=>true,'message'=>'Ruangan berhasil diperbarui!']);
