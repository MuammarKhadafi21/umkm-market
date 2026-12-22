<?php
require_once "config.php"; require_once "functions.php"; $pageTitle="Prediksi"; $err=""; $out=null;
$nama=trim($_POST["nama_ban"]??""); $periode=trim($_POST["periode"]??""); $harga=(float)($_POST["harga"]??0);
$stok=(int)($_POST["stok_awal"]??0); $promo=(int)($_POST["promo"]??0); $lalu=(int)($_POST["penjualan_bulan_lalu"]??0); $k=(int)($_POST["k"]??3);
if($_SERVER["REQUEST_METHOD"]==="POST"){
$count=(int)$conn->query("SELECT COUNT(*) n FROM data_latih")->fetch_assoc()["n"];
if($nama===""||$periode===""||$harga<=0||$stok<0||$lalu<0||!in_array($promo,[0,1],true))$err="Lengkapi semua data dengan benar.";
elseif($k<1||$k>$count)$err="Nilai K harus antara 1 sampai jumlah data latih ($count).";
else{$train=[];$q=$conn->query("SELECT * FROM data_latih");while($r=$q->fetch_assoc())$train[]=$r;
try{$out=knnPredict($train,["harga"=>$harga,"stok_awal"=>$stok,"promo"=>$promo,"penjualan_bulan_lalu"=>$lalu],$k);
$pred=$out["rounded"];$st=$conn->prepare("INSERT INTO riwayat_prediksi (periode,nama_ban,harga,stok_awal,promo,penjualan_bulan_lalu,nilai_k,prediksi_penjualan) VALUES (?,?,?,?,?,?,?,?)");
$st->bind_param("ssdiiiii",$periode,$nama,$harga,$stok,$promo,$lalu,$k,$pred);if(!$st->execute())$err="Hasil dihitung tetapi gagal disimpan: ".$st->error;
}catch(Exception $ex){$err=$ex->getMessage();$out=null;}}}
require "header.php"; ?>
<div class="card"><h1>Prediksi Penjualan Ban</h1><p class="muted">Masukkan karakteristik periode yang ingin diprediksi.</p><?php if($err):?><div class="alert warn"><?=e($err)?></div><?php endif;?>
<form method="post"><div class="form-grid">
<div><label>Periode prediksi</label><input name="periode" placeholder="2026-12" required value="<?=e($periode)?>"></div>
<div><label>Nama / jenis ban</label><input name="nama_ban" required value="<?=e($nama)?>"></div>
<div><label>Harga (Rp)</label><input type="number" min="1" name="harga" required value="<?=e($harga?: "")?>"></div>
<div><label>Stok awal (unit)</label><input type="number" min="0" name="stok_awal" required value="<?=e($stok)?>"></div>
<div><label>Promo</label><select name="promo"><option value="0" <?=$promo===0?"selected":""?>>Tidak</option><option value="1" <?=$promo===1?"selected":""?>>Ya</option></select></div>
<div><label>Penjualan bulan lalu (unit)</label><input type="number" min="0" name="penjualan_bulan_lalu" required value="<?=e($lalu)?>"></div>
<div><label>Nilai K</label><input type="number" min="1" name="k" required value="<?=e($k)?>"></div></div><button class="btn green" type="submit">Hitung Prediksi</button></form></div>
<?php if($out):?><div class="card"><h3>Hasil Prediksi</h3><div class="result"><?=$out["rounded"]?> unit</div><p>Nilai rata-rata sebelum pembulatan: <b><?=number_format($out["prediction"],2,",",".")?> unit</b>.</p><p class="muted">Rata-rata jumlah terjual dari <?=$k?> tetangga terdekat.</p>
<h3>Tetangga Terdekat</h3><div class="table-wrap"><table><tr><th>No</th><th>Periode</th><th>Nama Ban</th><th>Aktual Terjual</th><th>Jarak Euclidean</th></tr><?php foreach($out["neighbors"] as $i=>$n):?><tr><td><?=$i+1?></td><td><?=e($n["periode"])?></td><td><?=e($n["nama_ban"])?></td><td><?=$n["jumlah_terjual"]?> unit</td><td><?=number_format($n["jarak"],5,",",".")?></td></tr><?php endforeach;?></table></div></div><?php endif;?>
<?php require "footer.php"; ?>