<?php require_once'../../config/database.php';header('Content-Type: application/json');$conn=getConnection();
$id=(int)$_POST['id_ruangan'];$r=$conn->query("SELECT * FROM m_ruangan WHERE id_ruangan=$id")->fetch_assoc();
if(!$r){echo json_encode(['success'=>false,'message'=>'Data tidak ditemukan!']);exit;}
$conn->query("DELETE FROM m_ruangan WHERE id_ruangan=$id");
$log=$conn->real_escape_string("HAPUS: Ruangan {$r['nama_ruangan']} dihapus pada ".date('d/m/Y H:i:s'));
$conn->query("INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");
echo json_encode(['success'=>true,'message'=>'Ruangan berhasil dihapus!']);
