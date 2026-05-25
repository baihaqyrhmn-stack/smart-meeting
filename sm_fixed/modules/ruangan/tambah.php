<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$n=$conn->real_escape_string(trim($_POST['nama_ruangan']));$k=(int)$_POST['kapasitas'];$f=$conn->real_escape_string(trim($_POST['fasilitas']));
$cek=$conn->query("SELECT id_ruangan FROM m_ruangan WHERE nama_ruangan='$n'");
if($cek->num_rows>0){echo json_encode(['success'=>false,'message'=>'Nama ruangan sudah ada!']);exit;}
$conn->query("INSERT INTO m_ruangan (nama_ruangan,kapasitas,fasilitas) VALUES ('$n',$k,'$f')");
echo json_encode(['success'=>true,'message'=>'Ruangan berhasil ditambahkan!']);
