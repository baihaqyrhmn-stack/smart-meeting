<?php
require_once '../../config/database.php';
$conn=getConnection();
$total=$conn->query("SELECT COUNT(*) t FROM m_karyawan")->fetch_assoc()['t'];
$divisi=$conn->query("SELECT COUNT(DISTINCT divisi) t FROM m_karyawan")->fetch_assoc()['t'];
$ky=$conn->query("SELECT * FROM m_karyawan ORDER BY nama_karyawan");
include'../../includes/header.php';
?>
<div class="ph">
  <div class="ph-left">
    <h1>👤 Data Karyawan</h1>
    <p>Manajemen Data Karyawan</p>
  </div>
  <button class="btn btn-md btn-p" onclick="om('mT')">+ Tambah Karyawan</button>
</div>
<div class="stats s2">
  <div class="sc blue">
    <div class="sc-tag">👤 Total Karyawan</div>
    <div class="sc-num"><?=$total?></div>
  </div>
  <div class="sc grn">
    <div class="sc-tag">🏢 Jumlah Divisi</div>
    <div class="sc-num"><?=$divisi?></div>
  </div>
</div>
<div class="toolbar">
  <input class="si" id="sSrc" placeholder="🔍  Cari nama, NIK, atau divisi..." oninput="ft()">
</div>
<div class="tw">
<table id="tbl">
  <thead><tr><th>No</th><th>NIK</th><th>Nama Karyawan</th><th>Divisi</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no=1;while($r=$ky->fetch_assoc()):?>
  <tr data-s="<?=strtolower($r['nik'].' '.$r['nama_karyawan'].' '.$r['divisi'])?>">
    <td><?=$no++?></td>
    <td><?=htmlspecialchars($r['nik'])?></td>
    <td><?=htmlspecialchars($r['nama_karyawan'])?></td>
    <td><?=htmlspecialchars($r['divisi'])?></td>
    <td style="white-space:nowrap">
      <button class="btn btn-sm btn-e" onclick="oe(<?=htmlspecialchars(json_encode($r))?>)">Edit</button>
      <button class="btn btn-sm btn-d" onclick="oh(<?=$r['id_karyawan']?>,'<?=htmlspecialchars($r['nama_karyawan'])?>')">Hapus</button>
    </td>
  </tr>
  <?php endwhile;?>
  </tbody>
</table>
</div>

<!-- MODAL TAMBAH -->
<div class="ov" id="mT"><div class="modal">
  <div class="mh"><h3>+ Tambah Karyawan</h3><button class="mh-x" onclick="cm('mT')">&times;</button></div>
  <div id="alT"></div>
  <form id="fT">
    <div class="fg"><label class="fl">NIK</label><input type="text" name="nik" class="fc" required placeholder="EMP006"></div>
    <div class="fg"><label class="fl">Nama Karyawan</label><input type="text" name="nama_karyawan" class="fc" required placeholder="Nama lengkap"></div>
    <div class="fg"><label class="fl">Divisi</label><input type="text" name="divisi" class="fc" placeholder="IT Development"></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mT')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan</button>
    </div>
  </form>
</div></div>

<!-- MODAL EDIT -->
<div class="ov" id="mE"><div class="modal">
  <div class="mh"><h3>✏️ Edit Karyawan</h3><button class="mh-x" onclick="cm('mE')">&times;</button></div>
  <div id="alE"></div>
  <form id="fE">
    <input type="hidden" name="id_karyawan" id="eId">
    <div class="fg"><label class="fl">NIK</label><input type="text" name="nik" id="eN" class="fc" required></div>
    <div class="fg"><label class="fl">Nama Karyawan</label><input type="text" name="nama_karyawan" id="eNm" class="fc" required></div>
    <div class="fg"><label class="fl">Divisi</label><input type="text" name="divisi" id="eD" class="fc"></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mE')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan Perubahan</button>
    </div>
  </form>
</div></div>

<!-- MODAL HAPUS -->
<div class="ov" id="mH"><div class="modal" style="max-width:420px">
  <div class="mh"><h3>🗑️ Hapus Karyawan</h3><button class="mh-x" onclick="cm('mH')">&times;</button></div>
  <div class="del-box">Yakin hapus karyawan <strong id="hN"></strong>?</div>
  <p style="font-size:.82rem;color:#60a5fa;margin-bottom:.8rem">Ketik <strong style="color:#dc2626">HAPUS</strong>:</p>
  <input type="text" id="hK" class="fc" placeholder="Ketik HAPUS" style="margin-bottom:1rem">
  <input type="hidden" id="hId">
  <div id="alH" style="margin-bottom:.5rem"></div>
  <div class="fa">
    <button class="btn btn-md btn-g" onclick="cm('mH')">Batal</button>
    <button class="btn btn-md btn-danger" onclick="konfH()">Hapus</button>
  </div>
</div></div>

<script>
function ft(){const v=document.getElementById('sSrc').value.toLowerCase();let no=1;document.querySelectorAll('#tbl tbody tr').forEach(r=>{const ok=r.dataset.s.includes(v);r.style.display=ok?'':'none';if(ok)r.cells[0].textContent=no++;});}
function om(id){document.getElementById(id).classList.add('on');}
function cm(id){document.getElementById(id).classList.remove('on');}
document.getElementById('fT').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);
  const d=await(await fetch('/modules/karyawan/tambah.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mT');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alT').innerHTML='<div class="al al-err">'+d.message+'</div>';
});
function oe(r){document.getElementById('eId').value=r.id_karyawan;document.getElementById('eN').value=r.nik;document.getElementById('eNm').value=r.nama_karyawan;document.getElementById('eD').value=r.divisi;document.getElementById('alE').innerHTML='';om('mE');}
document.getElementById('fE').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);
  const d=await(await fetch('/modules/karyawan/edit.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mE');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alE').innerHTML='<div class="al al-err">'+d.message+'</div>';
});
function oh(id,nama){document.getElementById('hId').value=id;document.getElementById('hN').textContent=nama;document.getElementById('hK').value='';document.getElementById('alH').innerHTML='';om('mH');}
async function konfH(){
  if(document.getElementById('hK').value.trim()!=='HAPUS'){document.getElementById('alH').innerHTML='<div class="al al-err">Kode salah! Ketik HAPUS (kapital)</div>';return;}
  const fd=new FormData();fd.append('id_karyawan',document.getElementById('hId').value);
  const d=await(await fetch('/modules/karyawan/hapus.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mH');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alH').innerHTML='<div class="al al-err">'+d.message+'</div>';
}
</script>
<?php include'../../includes/footer.php';?>
