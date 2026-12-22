<?php
require_once "config.php"; $pageTitle="Data Latih"; $msg="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
$id=(int)($_POST["id"]??0); $p=trim($_POST["periode"]??""); $n=trim($_POST["nama_ban"]??"");
$h=(float)($_POST["harga"]??0); $s=(int)($_POST["stok_awal"]??0); $pr=(int)($_POST["promo"]??0);
$l=(int)($_POST["penjualan_bulan_lalu"]??0); $t=(int)($_POST["jumlah_terjual"]??0);
if($p===""||$n===""||$h<=0||$s<0||!in_array($pr,[0,1],true)||$l<0||$t<0) $msg="Periksa isian. Harga harus lebih dari 0 dan jumlah unit tidak boleh negatif.";
else{
if($id){$st=$conn->prepare("UPDATE data_latih SET periode=?,nama_ban=?,harga=?,stok_awal=?,promo=?,penjualan_bulan_lalu=?,jumlah_terjual=? WHERE id=?");$st->bind_param("ssdiiiii",$p,$n,$h,$s,$pr,$l,$t,$id);}
else{$st=$conn->prepare("INSERT INTO data_latih (periode,nama_ban,harga,stok_awal,promo,penjualan_bulan_lalu,jumlah_terjual) VALUES (?,?,?,?,?,?,?)");$st->bind_param("ssdiiii",$p,$n,$h,$s,$pr,$l,$t);}
if($st->execute()){header("Location: data_latih.php?sukses=1");exit;} $msg="Gagal menyimpan: ".$st->error;
}}
if(isset($_GET["hapus"])){$id=(int)$_GET["hapus"];$st=$conn->prepare("DELETE FROM data_latih WHERE id=?");$st->bind_param("i",$id);$st->execute();header("Location: data_latih.php");exit;}
$edit=null;if(isset($_GET["edit"])){$id=(int)$_GET["edit"];$st=$conn->prepare("SELECT * FROM data_latih WHERE id=?");$st->bind_param("i",$id);$st->execute();$edit=$st->get_result()->fetch_assoc();}
$list=$conn->query("SELECT * FROM data_latih ORDER BY id DESC"); require "header.php"; ?>
<div class="card"><h1>Data Latih Penjualan</h1><p class="muted">Data contoh dapat diganti dengan catatan penjualan asli toko.</p>
<?php if(isset($_GET["sukses"])):?><div class="alert">Data berhasil disimpan.</div><?php endif;?><?php if($msg):?><div class="alert warn"><?=e($msg)?></div><?php endif;?>
<h3><?=$edit?"Edit Data":"Tambah Data Latih"?></h3><form method="post"><input type="hidden" name="id" value="<?=e($edit["id"]??0)?>">
<div class="form-grid">
<div><label>Periode</label><input name="periode" placeholder="2026-01" required value="<?=e($edit["periode"]??"")?>"></div>
<div><label>Nama / jenis ban</label><input name="nama_ban" required value="<?=e($edit["nama_ban"]??"")?>"></div>
<div><label>Harga (Rp)</label><input type="number" min="1" name="harga" required value="<?=e($edit["harga"]??"")?>"></div>
<div><label>Stok awal (unit)</label><input type="number" min="0" name="stok_awal" required value="<?=e($edit["stok_awal"]??0)?>"></div>
<div><label>Promo</label><select name="promo"><option value="0" <?=((int)($edit["promo"]??0)===0?"selected":"")?>>Tidak</option><option value="1" <?=((int)($edit["promo"]??0)===1?"selected":"")?>>Ya</option></select></div>
<div><label>Penjualan bulan lalu</label><input type="number" min="0" name="penjualan_bulan_lalu" required value="<?=e($edit["penjualan_bulan_lalu"]??0)?>"></div>
<div><label>Jumlah terjual aktual</label><input type="number" min="0" name="jumlah_terjual" required value="<?=e($edit["jumlah_terjual"]??0)?>"></div></div>
<button class="btn" type="submit"><?=$edit?"Simpan Perubahan":"Tambah Data"?></button> <?php if($edit):?><a class="btn gray" href="data_latih.php">Batal</a><?php endif;?></form></div>
<div class="card"><h3>Daftar Data Latih</h3><div class="table-wrap"><table><tr><th>No</th><th>Periode</th><th>Nama Ban</th><th>Harga</th><th>Stok</th><th>Promo</th><th>Terjual lalu</th><th>Aktual terjual</th><th>Aksi</th></tr>
<?php $no=1;while($r=$list->fetch_assoc()):?><tr><td><?=$no++?></td><td><?=e($r["periode"])?></td><td><?=e($r["nama_ban"])?></td><td><?=rupiah($r["harga"])?></td><td><?=$r["stok_awal"]?></td><td><?=$r["promo"]?"Ya":"Tidak"?></td><td><?=$r["penjualan_bulan_lalu"]?></td><td><?=$r["jumlah_terjual"]?></td><td><a class="btn gray" href="?edit=<?=$r["id"]?>">Edit</a> <a class="btn red" onclick="return confirm('Hapus data?')" href="?hapus=<?=$r["id"]?>">Hapus</a></td></tr><?php endwhile;?></table></div></div>
<?php require "footer.php"; ?>