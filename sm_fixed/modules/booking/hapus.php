<?php
require_once '../../config/database.php';
header('Content-Type: application/json');
$conn=getConnection();
$id=(int)$_POST['id_booking'];
$b=$conn->query("SELECT b.*,k.nama_karyawan,k.divisi,r.nama_ruangan FROM t_booking b JOIN m_karyawan k ON b.id_karyawan=k.id_karyawan JOIN m_ruangan r ON b.id_ruang=r.id_ruangan WHERE b.id_booking=$id")->fetch_assoc();
if(!$b){echo json_encode(['success'=>false,'message'=>'Data tidak ditemukan!']);exit;}
$conn->query("DELETE FROM t_booking WHERE id_booking=$id");
$waktu=date('d/m/Y H:i:s');
$log=$conn->real_escape_string("HAPUS: Booking ID $id oleh {$b['nama_karyawan']} ({$b['divisi']}) - {$b['nama_ruangan']} tgl {$b['tanggal_rapat']} jam {$b['jam_mulai']}-{$b['jam_selesai']} - hapus pada $waktu");
$conn->query("INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");
echo json_encode(['success'=>true,'message'=>'Data peminjaman berhasil dihapus!']);
