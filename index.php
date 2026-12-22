<?php
require_once "config.php"; $pageTitle="Dashboard";
$total=(int)$conn->query("SELECT COUNT(*) n FROM data_latih")->fetch_assoc()["n"];
$logs=(int)$conn->query("SELECT COUNT(*) n FROM riwayat_prediksi")->fetch_assoc()["n"];
$avg=(float)$conn->query("SELECT COALESCE(AVG(jumlah_terjual),0) n FROM data_latih")->fetch_assoc()["n"];
require "header.php"; ?>
<div class="card"><h1>Dashboard</h1><p class="muted">Sistem memperkirakan jumlah penjualan ban berdasarkan kemiripan data historis menggunakan KNN Regression.</p>
<div class="grid"><div class="stat">Jumlah data latih<strong><?=$total?></strong></div><div class="stat">Prediksi tersimpan<strong><?=$logs?></strong></div><div class="stat">Rata-rata penjualan<strong><?=number_format($avg,1,",",".")?> unit</strong></div></div></div>
<div class="card"><h3>Alur penggunaan</h3><p>1. Masukkan catatan historis pada Data Latih.</p><p>2. Isi karakteristik periode yang ingin diprediksi.</p><p>3. Sistem menghitung jarak Euclidean, mengambil K tetangga terdekat, lalu merata-ratakan penjualan aktual mereka.</p><a class="btn" href="data_latih.php">Kelola Data Latih</a> <a class="btn green" href="prediksi.php">Mulai Prediksi</a></div>
<div class="card"><h3>Atribut model</h3><table><tr><th>Atribut</th><th>Keterangan</th><th>Peran</th></tr><tr><td>Harga</td><td>Harga jual ban (Rp)</td><td>Input</td></tr><tr><td>Stok awal</td><td>Stok pada awal periode</td><td>Input</td></tr><tr><td>Promo</td><td>0=tidak, 1=ya</td><td>Input</td></tr><tr><td>Penjualan bulan lalu</td><td>Unit terjual bulan sebelumnya</td><td>Input</td></tr><tr><td>Jumlah terjual</td><td>Unit terjual aktual</td><td>Target</td></tr></table></div>
<?php require "footer.php"; ?>