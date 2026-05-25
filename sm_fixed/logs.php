<?php
require_once 'config/database.php';
$conn=getConnection();
$logs=$conn->query("SELECT * FROM t_log_aktivitas ORDER BY created_at DESC");
include'includes/header.php';
?>
<div class="ph">
  <div class="ph-left">
    <h1>📋 Log Aktivitas</h1>
    <p>Riwayat semua aktivitas sistem</p>
  </div>
</div>
<div class="toolbar">
  <input class="si" id="sSrc" placeholder="🔍  Cari log aktivitas..." oninput="ft()">
</div>
<div class="tw">
<table id="tbl">
  <thead><tr><th>No</th><th>Keterangan</th><th>Waktu</th></tr></thead>
  <tbody>
  <?php $no=1;while($r=$logs->fetch_assoc()):?>
  <tr data-s="<?=strtolower($r['keterangan'])?>">
    <td><?=$no++?></td>
    <td style="font-size:.82rem"><?=htmlspecialchars($r['keterangan'])?></td>
    <td style="white-space:nowrap;font-size:.75rem;color:#64748b"><?=date('d/m/Y H:i:s',strtotime($r['created_at']))?></td>
  </tr>
  <?php endwhile;?>
  </tbody>
</table>
</div>
<script>
function ft(){const v=document.getElementById('sSrc').value.toLowerCase();let no=1;document.querySelectorAll('#tbl tbody tr').forEach(r=>{const ok=r.dataset.s.includes(v);r.style.display=ok?'':'none';if(ok)r.cells[0].textContent=no++;});}
</script>
<?php include'includes/footer.php';?>
