<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$id=(int)$_POST['id_karyawan'];$k=$conn->query("SELECT * FROM m_karyawan WHERE id_karyawan=$id")->fetch_assoc();
if(!$k){echo json_encode(['success'=>false,'message'=>'Data tidak ditemukan!']);exit;}
$conn->query("DELETE FROM m_karyawan WHERE id_karyawan=$id");
$log=$conn->real_escape_string("HAPUS: Karyawan {$k['nama_karyawan']} (NIK:{$k['nik']}) divisi {$k['divisi']} - hapus ".date('d/m/Y H:i:s'));
$conn->query("INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");
echo json_encode(['success'=>true,'message'=>'Karyawan berhasil dihapus!']);
