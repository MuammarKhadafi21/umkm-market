<?php
require_once "config.php"; $pageTitle="Riwayat Prediksi";
if(isset($_GET["hapus"])){$id=(int)$_GET["hapus"];$st=$conn->prepare("DELETE FROM riwayat_prediksi WHERE id=?");$st->bind_param("i",$id);$st->execute();header("Location: riwayat.php");exit;}
$list=$conn->query("SELECT * FROM riwayat_prediksi ORDER BY id DESC");require "header.php";?>
<div class="card"><h1>Riwayat Prediksi</h1><div class="table-wrap"><table><tr><th>No</th><th>Waktu</th><th>Periode</th><th>Nama Ban</th><th>Harga</th><th>Stok</th><th>Promo</th><th>Penjualan Lalu</th><th>K</th><th>Prediksi</th><th>Aksi</th></tr>
<?php $no=1;while($r=$list->fetch_assoc()):?><tr><td><?=$no++?></td><td><?=e($r["created_at"])?></td><td><?=e($r["periode"])?></td><td><?=e($r["nama_ban"])?></td><td><?=rupiah($r["harga"])?></td><td><?=$r["stok_awal"]?></td><td><?=$r["promo"]?"Ya":"Tidak"?></td><td><?=$r["penjualan_bulan_lalu"]?></td><td><?=$r["nilai_k"]?></td><td><b><?=$r["prediksi_penjualan"]?> unit</b></td><td><a class="btn red" onclick="return confirm('Hapus riwayat?')" href="?hapus=<?=$r["id"]?>">Hapus</a></td></tr><?php endwhile;?></table></div></div>
<?php require "footer.php"; ?>