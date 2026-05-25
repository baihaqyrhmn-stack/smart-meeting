<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$id=(int)$_POST['id_karyawan'];$nik=$conn->real_escape_string(trim($_POST['nik']));$nm=$conn->real_escape_string(trim($_POST['nama_karyawan']));$div=$conn->real_escape_string(trim($_POST['divisi']));
$cek=$conn->query("SELECT id_karyawan FROM m_karyawan WHERE (nik='$nik' OR nama_karyawan='$nm') AND id_karyawan!=$id");
if($cek->num_rows>0){echo json_encode(['success'=>false,'message'=>'NIK atau nama sudah digunakan karyawan lain!']);exit;}
$conn->query("UPDATE m_karyawan SET nik='$nik',nama_karyawan='$nm',divisi='$div' WHERE id_karyawan=$id");
echo json_encode(['success'=>true,'message'=>'Data karyawan berhasil diperbarui!']);
