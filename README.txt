APLIKASI KNN PREDIKSI PENJUALAN BAN
Judul: Penerapan Algoritma K-Nearest Neighbor (KNN) untuk Prediksi Penjualan Ban pada Toko Ban Berbasis Web.

FITUR
- Dashboard
- CRUD data latih penjualan
- Prediksi jumlah unit terjual dengan KNN Regression
- Daftar K tetangga terdekat dan jarak Euclidean
- Riwayat prediksi

INSTALASI XAMPP
1. Aktifkan Apache dan MySQL di XAMPP.
2. Ekstrak folder aplikasi_knn_prediksi_penjualan_ban ke C:\xampp\htdocs\
3. Buka http://localhost/phpmyadmin
4. Pilih Import, lalu pilih file database.sql.
5. Buka http://localhost/aplikasi_knn_prediksi_penjualan_ban/

KONFIGURASI
config.php menggunakan host localhost, user root, password kosong, database db_knn_toko_ban.
Sesuaikan jika konfigurasi MySQL berbeda.

CARA KERJA
Model ini adalah KNN Regression, karena target prediksi berupa angka jumlah unit ban terjual.
Fitur input: harga, stok awal, promo (0/1), dan penjualan bulan lalu.
Target: jumlah terjual aktual.
Fitur dinormalisasi Min-Max, jarak dihitung menggunakan Euclidean Distance, lalu sistem mengambil K tetangga terdekat. Prediksi adalah rata-rata target dari K tetangga tersebut.

PENTING UNTUK PENELITIAN
Data SQL adalah DATA DUMMY untuk uji coba, bukan data toko nyata. Ganti dengan data historis toko.
Uji beberapa nilai K (misalnya 3, 5, 7) dan evaluasi menggunakan data uji terpisah, MAE atau RMSE. Prototipe ini belum menyediakan pembagian data latih/uji dan evaluasi otomatis.
