<?php
require_once '../../config/database.php';
$conn=getConnection();
$today=date('Y-m-d');
$total =$conn->query("SELECT COUNT(*) t FROM m_ruangan")->fetch_assoc()['t'];
$pakai =$conn->query("SELECT COUNT(DISTINCT id_ruang) t FROM t_booking WHERE tanggal_rapat='$today' AND status='Pinjam'")->fetch_assoc()['t'];
$sedia =$total-$pakai;
$books =$conn->query("SELECT b.*,k.nama_karyawan,k.divisi,r.nama_ruangan FROM t_booking b JOIN m_karyawan k ON b.id_karyawan=k.id_karyawan JOIN m_ruangan r ON b.id_ruang=r.id_ruangan ORDER BY b.tanggal_rapat DESC,b.jam_mulai DESC");
$rg    =$conn->query("SELECT * FROM m_ruangan ORDER BY nama_ruangan");
$ky    =$conn->query("SELECT * FROM m_karyawan ORDER BY nama_karyawan");
$msg='';
if(!isset($_SESSION))session_start();
if(isset($_SESSION['msg'])){$msg=$_SESSION['msg'];unset($_SESSION['msg']);}
include'../../includes/header.php';
?>

<div class="ph">
  <div class="ph-left">
    <h1>📅 Data Peminjaman Ruang</h1>
    <p>Hari ini: <?=date('d F Y')?></p>
  </div>
  <button class="btn btn-md btn-p" onclick="om('mTambah')">+ Tambah Peminjaman</button>
</div>

<div class="stats s3">
  <div class="sc blue">
    <div class="sc-tag">🏛️ Total Ruangan</div>
    <div class="sc-num"><?=$total?></div>
  </div>
  <div class="sc grn">
    <div class="sc-tag">✅ Tersedia</div>
    <div class="sc-num"><?=$sedia?></div>
  </div>
  <div class="sc red">
    <div class="sc-tag">🔴 Digunakan</div>
    <div class="sc-num"><?=$pakai?></div>
  </div>
</div>

<?php if($msg):?><div class="al al-ok"><?=htmlspecialchars($msg)?></div><?php endif;?>

<div class="toolbar">
  <input class="si" id="sSrc" placeholder="🔍  Cari ruangan, peminjam, agenda..." oninput="ft()">
  <input class="si si-sm" type="date" id="sTgl" onchange="ft()" title="Filter Tanggal">
  <button class="btn btn-md btn-g" onclick="cr()">↺ Reset</button>
</div>

<div class="tw">
<table id="tbl">
  <thead><tr>
    <th>No</th><th>Tanggal</th><th>Waktu</th><th>Ruangan</th>
    <th>Peminjam</th><th>Divisi</th><th>Agenda</th><th>Aksi</th>
  </tr></thead>
  <tbody>
  <?php $no=1;while($r=$books->fetch_assoc()):?>
  <tr data-tgl="<?=$r['tanggal_rapat']?>" data-s="<?=strtolower($r['nama_ruangan'].' '.$r['nama_karyawan'].' '.$r['agenda'].' '.$r['divisi'])?>">
    <td><?=$no++?></td>
    <td><?=date('d/m/Y',strtotime($r['tanggal_rapat']))?></td>
    <td><?=substr($r['jam_mulai'],0,5)?> – <?=substr($r['jam_selesai'],0,5)?></td>
    <td><?=htmlspecialchars($r['nama_ruangan'])?></td>
    <td><?=htmlspecialchars($r['nama_karyawan'])?></td>
    <td><?=htmlspecialchars($r['divisi'])?></td>
    <td><?=htmlspecialchars($r['agenda'])?></td>
    <td style="white-space:nowrap">
      <button class="btn btn-sm btn-e" onclick="oe(<?=htmlspecialchars(json_encode($r))?>)">Edit</button>
      <button class="btn btn-sm btn-d" onclick="oh(<?=$r['id_booking']?>,'<?=htmlspecialchars($r['nama_ruangan'])?>')">Hapus</button>
    </td>
  </tr>
  <?php endwhile;?>
  </tbody>
</table>
</div>

<!-- MODAL TAMBAH -->
<div class="ov" id="mTambah">
<div class="modal">
  <div class="mh"><h3>+ Tambah Peminjaman</h3><button class="mh-x" onclick="cm('mTambah')">&times;</button></div>
  <div id="alT"></div>
  <form id="fT">
    <div class="fg"><label class="fl">Tanggal Rapat</label><input type="date" name="tanggal_rapat" class="fc" required></div>
    <div class="fr2">
      <div class="fg"><label class="fl">Jam Mulai</label><input type="time" name="jam_mulai" class="fc" required></div>
      <div class="fg"><label class="fl">Jam Selesai</label><input type="time" name="jam_selesai" class="fc" required></div>
    </div>
    <div class="fr2">
      <div class="fg">
        <label class="fl">Ruangan</label>
        <select name="id_ruang" class="fc" required>
          <option value="">Pilih Ruangan</option>
          <?php $rg->data_seek(0);while($x=$rg->fetch_assoc()):?>
          <option value="<?=$x['id_ruangan']?>"><?=htmlspecialchars($x['nama_ruangan'])?></option>
          <?php endwhile;?>
        </select>
      </div>
      <div class="fg">
        <label class="fl">Peminjam</label>
        <div class="acw">
          <input type="text" id="cK" class="fc" placeholder="Cari nama..." autocomplete="off" oninput="cari(this.value)">
          <input type="hidden" name="id_karyawan" id="kHid">
          <div class="acl" id="kList">
            <?php $ky->data_seek(0);while($k=$ky->fetch_assoc()):?>
            <div class="aci" onclick="pilih(<?=$k['id_karyawan']?>,'<?=htmlspecialchars($k['nama_karyawan'])?>','<?=htmlspecialchars($k['divisi'])?>')">
              <?=htmlspecialchars($k['nama_karyawan'])?> — <?=htmlspecialchars($k['divisi'])?>
            </div>
            <?php endwhile;?>
          </div>
        </div>
      </div>
    </div>
    <div class="fg"><label class="fl">Divisi</label><input type="text" name="divisi_display" id="dvs" class="fc" disabled placeholder="Otomatis terisi"></div>
    <div class="fg"><label class="fl">Agenda</label><input type="text" name="agenda" class="fc" placeholder="Topik rapat" required></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mTambah')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan</button>
    </div>
  </form>
</div></div>

<!-- MODAL EDIT -->
<div class="ov" id="mEdit">
<div class="modal">
  <div class="mh"><h3>✏️ Edit Peminjaman</h3><button class="mh-x" onclick="cm('mEdit')">&times;</button></div>
  <div id="alE"></div>
  <form id="fE">
    <input type="hidden" name="id_booking" id="eId">
    <div class="fg"><label class="fl">Tanggal Rapat</label><input type="date" name="tanggal_rapat" id="eTgl" class="fc" required></div>
    <div class="fr2">
      <div class="fg"><label class="fl">Jam Mulai</label><input type="time" name="jam_mulai" id="eJm" class="fc" required></div>
      <div class="fg"><label class="fl">Jam Selesai</label><input type="time" name="jam_selesai" id="eJs" class="fc" required></div>
    </div>
    <div class="fr2">
      <div class="fg">
        <label class="fl">Ruangan</label>
        <select name="id_ruang" id="eRg" class="fc" required>
          <?php $rg->data_seek(0);while($x=$rg->fetch_assoc()):?>
          <option value="<?=$x['id_ruangan']?>"><?=htmlspecialchars($x['nama_ruangan'])?></option>
          <?php endwhile;?>
        </select>
      </div>
      <div class="fg">
        <label class="fl">Peminjam</label>
        <select name="id_karyawan" id="eKy" class="fc" required>
          <?php $ky->data_seek(0);while($k=$ky->fetch_assoc()):?>
          <option value="<?=$k['id_karyawan']?>"><?=htmlspecialchars($k['nama_karyawan'])?></option>
          <?php endwhile;?>
        </select>
      </div>
    </div>
    <div class="fg"><label class="fl">Agenda</label><input type="text" name="agenda" id="eAg" class="fc" required></div>
    <div class="fa">
      <button type="button" class="btn btn-md btn-g" onclick="cm('mEdit')">Batal</button>
      <button type="submit" class="btn btn-md btn-p">Simpan Perubahan</button>
    </div>
  </form>
</div></div>

<!-- MODAL HAPUS -->
<div class="ov" id="mHapus">
<div class="modal" style="max-width:420px">
  <div class="mh"><h3>🗑️ Hapus Peminjaman</h3><button class="mh-x" onclick="cm('mHapus')">&times;</button></div>
  <div class="del-box">Yakin hapus peminjaman <strong id="hNama"></strong>?</div>
  <p style="font-size:.82rem;color:#60a5fa;margin-bottom:.8rem">Ketik <strong style="color:#dc2626">HAPUS</strong> untuk konfirmasi:</p>
  <input type="text" id="hKode" class="fc" placeholder="Ketik HAPUS" style="margin-bottom:1rem">
  <input type="hidden" id="hId">
  <div id="alH" style="margin-bottom:.5rem"></div>
  <div class="fa">
    <button class="btn btn-md btn-g" onclick="cm('mHapus')">Batal</button>
    <button class="btn btn-md btn-danger" onclick="konfHapus()">Hapus</button>
  </div>
</div></div>

<script>
function ft(){
  const s=document.getElementById('sSrc').value.toLowerCase();
  const t=document.getElementById('sTgl').value;
  let no=1;
  document.querySelectorAll('#tbl tbody tr').forEach(r=>{
    const ok=(!s||r.dataset.s.includes(s))&&(!t||r.dataset.tgl===t);
    r.style.display=ok?'':'none';
    if(ok)r.cells[0].textContent=no++;
  });
}
function cr(){document.getElementById('sSrc').value='';document.getElementById('sTgl').value='';ft();}
function om(id){document.getElementById(id).classList.add('on');}
function cm(id){document.getElementById(id).classList.remove('on');}

function cari(v){
  const l=document.getElementById('kList');
  if(v.length>0){
    l.style.display='block';
    l.querySelectorAll('.aci').forEach(i=>{i.style.display=i.textContent.toLowerCase().includes(v.toLowerCase())?'':'none';});
  }else{l.style.display='none';document.getElementById('kHid').value='';document.getElementById('dvs').value='';}
}
function pilih(id,nama,div){
  document.getElementById('cK').value=nama;
  document.getElementById('kHid').value=id;
  document.getElementById('dvs').value=div;
  document.getElementById('kList').style.display='none';
}
document.addEventListener('click',e=>{if(!e.target.closest('.acw'))document.getElementById('kList').style.display='none';});

document.getElementById('fT').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);fd.append('action','tambah');
  if(fd.get('jam_mulai')>=fd.get('jam_selesai')){document.getElementById('alT').innerHTML='<div class="al al-err">Jam selesai harus lebih besar dari jam mulai!</div>';return;}
  if(!fd.get('id_karyawan')){document.getElementById('alT').innerHTML='<div class="al al-err">Pilih nama peminjam terlebih dahulu!</div>';return;}
  const d=await(await fetch('/modules/booking/proses_tambah.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mTambah');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alT').innerHTML='<div class="al al-err">'+d.message+'</div>';
});

function oe(r){
  document.getElementById('eId').value=r.id_booking;
  document.getElementById('eTgl').value=r.tanggal_rapat;
  document.getElementById('eJm').value=r.jam_mulai;
  document.getElementById('eJs').value=r.jam_selesai;
  document.getElementById('eRg').value=r.id_ruang;
  document.getElementById('eKy').value=r.id_karyawan;
  document.getElementById('eAg').value=r.agenda;
  document.getElementById('alE').innerHTML='';
  om('mEdit');
}
document.getElementById('fE').addEventListener('submit',async function(e){
  e.preventDefault();const fd=new FormData(this);
  if(fd.get('jam_mulai')>=fd.get('jam_selesai')){document.getElementById('alE').innerHTML='<div class="al al-err">Jam selesai harus lebih besar dari jam mulai!</div>';return;}
  const d=await(await fetch('/modules/booking/edit.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mEdit');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alE').innerHTML='<div class="al al-err">'+d.message+'</div>';
});

function oh(id,nama){
  document.getElementById('hId').value=id;
  document.getElementById('hNama').textContent='ID: '+id;
  document.getElementById('hKode').value='';
  document.getElementById('alH').innerHTML='';
  om('mHapus');
}
async function konfHapus(){
  if(document.getElementById('hKode').value.trim()!=='HAPUS'){document.getElementById('alH').innerHTML='<div class="al al-err">Kode salah! Ketik HAPUS (huruf kapital)</div>';return;}
  const fd=new FormData();fd.append('id_booking',document.getElementById('hId').value);
  const d=await(await fetch('/modules/booking/hapus.php',{method:'POST',body:fd})).json();
  if(d.success){cm('mHapus');showToast(d.message);setTimeout(()=>location.reload(),900);}
  else document.getElementById('alH').innerHTML='<div class="al al-err">'+d.message+'</div>';
}
</script>
<?php include'../../includes/footer.php';?>
