<?php
require_once '../../config/database.php';
header('Content-Type: application/json');
$conn=getConnection();
$idk=(int)$_POST['id_karyawan'];
$idr=(int)$_POST['id_ruang'];
$tgl=$conn->real_escape_string($_POST['tanggal_rapat']);
$jm=$conn->real_escape_string($_POST['jam_mulai']);
$js=$conn->real_escape_string($_POST['jam_selesai']);
$ag=$conn->real_escape_string($_POST['agenda']);
if($jm>=$js){echo json_encode(['success'=>false,'message'=>'Jam selesai harus lebih besar dari jam mulai!']);exit;}
$cr=$conn->query("SELECT b.*,k.divisi,k.nama_karyawan FROM t_booking b JOIN m_karyawan k ON b.id_karyawan=k.id_karyawan WHERE b.id_ruang=$idr AND b.tanggal_rapat='$tgl' AND b.status='Pinjam' AND ('$jm'<b.jam_selesai AND '$js'>b.jam_mulai) LIMIT 1");
if($cr->num_rows>0){$x=$cr->fetch_assoc();echo json_encode(['success'=>false,'message'=>"Ruangan sudah digunakan oleh Divisi {$x['divisi']} untuk agenda: {$x['agenda']}!"]);exit;}
$ck=$conn->query("SELECT * FROM t_booking WHERE id_karyawan=$idk AND tanggal_rapat='$tgl' AND status='Pinjam' AND ('$jm'<jam_selesai AND '$js'>jam_mulai) LIMIT 1");
if($ck->num_rows>0){echo json_encode(['success'=>false,'message'=>'Karyawan sudah memiliki peminjaman di waktu yang sama!']);exit;}
$conn->query("INSERT INTO t_booking (id_karyawan,id_ruang,tanggal_rapat,jam_mulai,jam_selesai,agenda,status) VALUES ($idk,$idr,'$tgl','$jm','$js','$ag','Pinjam')");
$kn=$conn->query("SELECT nama_karyawan FROM m_karyawan WHERE id_karyawan=$idk")->fetch_assoc();
$log=$conn->real_escape_string("Peminjaman baru oleh {$kn['nama_karyawan']} tanggal $tgl jam $jm-$js, agenda: $ag");
$conn->query("INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");
echo json_encode(['success'=>true,'message'=>'Data peminjaman berhasil ditambahkan!']);
