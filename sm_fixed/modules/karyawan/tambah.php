<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$nik=$conn->real_escape_string(trim($_POST['nik']));$nm=$conn->real_escape_string(trim($_POST['nama_karyawan']));$div=$conn->real_escape_string(trim($_POST['divisi']));
$cek=$conn->query("SELECT id_karyawan FROM m_karyawan WHERE nik='$nik' OR nama_karyawan='$nm'");
if($cek->num_rows>0){echo json_encode(['success'=>false,'message'=>'NIK atau nama karyawan sudah ada!']);exit;}
$conn->query("INSERT INTO m_karyawan (nik,nama_karyawan,divisi) VALUES ('$nik','$nm','$div')");
echo json_encode(['success'=>true,'message'=>'Karyawan berhasil ditambahkan!']);
