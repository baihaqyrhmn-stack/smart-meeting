<?php
require_once '../../config/database.php';
$conn=getConnection();
$total=$conn->query("SELECT COUNT(*) t FROM m_ruangan")->fetch_assoc()['t'];
$rg=$conn->query("SELECT * FROM m_ruangan ORDER BY nama_ruangan");
include'../../includes/header.php';
?>
<div class="ph">
  <div class="ph-left">
    <h1>🏛️ Data Ruangan</h1>
    <p>Manajemen Ruang Rapat</p>
  </div>
  <button class="btn btn-md btn-p" onclick="om('mT')">+ Tambah Ruangan</button>
</div>
<div class="stats s1">
  <div class="sc blue">
    <div class="sc-tag">🏛️ Total Ruangan</div>
    <div class="sc-num"><?=$total?></div>
  </div>
</div>
<div class="toolbar">
  <input class="si" placeholder="🔍  Cari nama ruangan atau fasilitas..." oninput="fr(this.value)">
</div>
<div class="rg" id="rGrid">
<?php while($r=$rg->fetch_assoc()):?>
<div class="rc" data-s="<?=strtolower($r['nama_ruangan'].' '.$r['fasilitas'])?>">
  <div class="rc-hd">
    <div class="rc-name"><?=htmlspecialchars($r['nama_ruangan'])?></div>
    <span class="rc-cap">👥 <?=$r['kapasitas']?> orang</span>
  </div>
  <div class="rc-fac"><?=htmlspecialchars($r['fasilitas'])?></div>
  <div class="rc-ft">
    <button class="btn btn-sm btn-e" onclick="oe(<?=htmlspecialchars(json_encode($r))?>)">Edit</button>
    <button class="btn btn-sm btn-d" onclick="oh(<?=$r['id_ruangan']?>,'<?=htmlspecialchars($r['nama_ruangan'])?>')">Hapus</button>
  </div>
</div>
<?php endwhile;?>
</div>

<!-- MODAL TAMBAH -->
<div class="ov" id="mT"><div class="modal">
  <div class="mh"><h3>+ Tambah Ruangan</h3><button class="mh-x" onclick="cm('mT')">&times;</button></div>
  <div id="alT"></div>
  <form id="fT">
    <div class="fg"><label class="fl">Nama Ruangan</label><input type="text" name="nama_ruangan" class="fc" required placeholder="R - Kalimantan"></div>
    <div class="fg"><label class="fl">Kapasitas (orang)</label><input type="number" name="kapasitas" class="fc" required min="1" placeholder="20"></div>
    <div class="fg"><label class="fl">Fasilitas</label><input type="text" name="fasilitas" class="fc" placeholder="Proyektor, AC, Whiteboard..."></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mT')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan</button>
    </div>
  </form>
</div></div>

<!-- MODAL EDIT -->
<div class="ov" id="mE"><div class="modal">
  <div class="mh"><h3>✏️ Edit Ruangan</h3><button class="mh-x" onclick="cm('mE')">&times;</button></div>
  <div id="alE"></div>
  <form id="fE">
    <input type="hidden" name="id_ruangan" id="eId">
    <div class="fg"><label class="fl">Nama Ruangan</label><input type="text" name="nama_ruangan" id="eN" class="fc" required></div>
    <div class="fg"><label class="fl">Kapasitas (orang)</label><input type="number" name="kapasitas" id="eK" class="fc" required min="1"></div>
    <div class="fg"><label class="fl">Fasilitas</label><input type="text" name="fasilitas" id="eF" class="fc"></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mE')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan Perubahan</button>
    </div>
  </form>
</div></div>

<!-- MODAL HAPUS -->
<div class="ov" id="mH"><div class="modal" style="max-width:420px">
  <div class="mh"><h3>🗑️ Hapus Ruangan</h3><button class="mh-x" onclick="cm('mH')">&times;</button></div>
  <div class="del-box">Yakin hapus ruangan <strong id="hN"></strong>?</div>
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
function fr(v){document.querySelectorAll('#rGrid .rc').forEach(c=>{c.style.display=c.dataset.s.includes(v.toLowerCase())?'':'none';});}
function om(id){document.getElementById(id).classList.add('on');}
function cm(id){document.getElementById(id).classList.remove('on');}
document.getElementById('fT').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);
  const d=await(await fetch('/modules/ruangan/tambah.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mT');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alT').innerHTML='<div class="al al-err">'+d.message+'</div>';
});
function oe(r){
  document.getElementById('eId').value=r.id_ruangan;
  document.getElementById('eN').value=r.nama_ruangan;
  document.getElementById('eK').value=r.kapasitas;
  document.getElementById('eF').value=r.fasilitas;
  document.getElementById('alE').innerHTML='';om('mE');
}
document.getElementById('fE').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);
  const d=await(await fetch('/modules/ruangan/edit.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mE');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alE').innerHTML='<div class="al al-err">'+d.message+'</div>';
});
function oh(id,nama){document.getElementById('hId').value=id;document.getElementById('hN').textContent=nama;document.getElementById('hK').value='';document.getElementById('alH').innerHTML='';om('mH');}
async function konfH(){
  if(document.getElementById('hK').value.trim()!=='HAPUS'){document.getElementById('alH').innerHTML='<div class="al al-err">Kode salah! Ketik HAPUS (kapital)</div>';return;}
  const fd=new FormData();fd.append('id_ruangan',document.getElementById('hId').value);
  const d=await(await fetch('/modules/ruangan/hapus.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mH');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alH').innerHTML='<div class="al al-err">'+d.message+'</div>';
}
</script>
<?php include'../../includes/footer.php';?>
