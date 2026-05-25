<?php
require_once '../../config/database.php';
header('Content-Type: application/json');
$conn=getConnection();
$id=(int)$_POST['id_booking'];
$idk=(int)$_POST['id_karyawan'];
$idr=(int)$_POST['id_ruang'];
$tgl=$conn->real_escape_string($_POST['tanggal_rapat']);
$jm=$conn->real_escape_string($_POST['jam_mulai']);
$js=$conn->real_escape_string($_POST['jam_selesai']);
$ag=$conn->real_escape_string($_POST['agenda']);
if($jm>=$js){echo json_encode(['success'=>false,'message'=>'Jam selesai harus lebih besar dari jam mulai!']);exit;}
$cr=$conn->query("SELECT b.*,k.divisi FROM t_booking b JOIN m_karyawan k ON b.id_karyawan=k.id_karyawan WHERE b.id_ruang=$idr AND b.tanggal_rapat='$tgl' AND b.id_booking!=$id AND b.status='Pinjam' AND ('$jm'<b.jam_selesai AND '$js'>b.jam_mulai) LIMIT 1");
if($cr->num_rows>0){$x=$cr->fetch_assoc();echo json_encode(['success'=>false,'message'=>"Ruangan sudah digunakan Divisi {$x['divisi']} untuk agenda: {$x['agenda']}!"]);exit;}
$conn->query("UPDATE t_booking SET id_karyawan=$idk,id_ruang=$idr,tanggal_rapat='$tgl',jam_mulai='$jm',jam_selesai='$js',agenda='$ag' WHERE id_booking=$id");
$log=$conn->real_escape_string("Edit booking ID $id - tanggal $tgl jam $jm-$js, agenda: $ag");
$conn->query("INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");
echo json_encode(['success'=>true,'message'=>'Data peminjaman berhasil diperbarui!']);
