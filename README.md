# PrankBuster

Aplikasi Web menggunakan framework Laravel (PHP) untuk mengelola pelaporan dan dokumentasi informasi, pengaduan, dan telepon iseng (prank call) kepolisian (BID TIK).

## Fitur Terbaru

### Log Audit Sistem
- **Automated Logging**: Seluruh tindakan `tambah`, `ubah`, dan `hapus` yang dilakukan oleh admin atau operator ke dalam data Pelaporan/Panggilan akan tercatat secara otomatis ke dalam database via `Auditable` Trait.
- **Halaman Histori**: Hanya pengguna dengan peran (role) **Admin** yang dapat mengakses menu Log Audit di sistem.
- **Export & Filtering**: Pada halaman Log Audit, admin dapat memfilter berdasarkan rentang waktu, melakukan pencarian spesifik (search), serta mengunduh hasil log ke dalam format PDF dan Excel.

### Optimasi Machine Learning
- **Decision Tree / Algoritma AI**: Aplikasi memanfaatkan klasifikasi ML menggunakan library `php-ai/php-ml` untuk menganalisa dan memprediksi secara mandiri (otomatis) kategori data baru sebagai `Prank` atau `Pengaduan` berdasarkan jumlah frekuensi laporan.
- **Performance Optimization**: Metode training & evaluasi *Machine Learning* telah dimaksimalkan dengan menekan beban pemrosesan *query* N+1 pada database (mampu mempercepat ekspor/impor lebih dari 90%), dan pembagian evaluasi (Random Split) yang lebih logis tanpa bias.

### Perbaikan Machine Learning

Berdasarkan analisis pada implementasi *Machine Learning* (terutama pada `MachineLearningHelper.php`), ditemukan beberapa kekurangan yang telah diperbaiki:

1. **Inkonsistensi Frekuensi (Data Leakage Risiko):**
Pada fungsi `predictKategori`, frekuensi kemunculan nomor pelapor untuk data yang akan diprediksi (`$freqCurrent`) sebelumnya dihitung dari seluruh data dalam database, termasuk kategori 'Informasi'. Padahal, model dilatih (`$frekuensiNomor`) secara spesifik dari subset data 'Prank' dan 'Pengaduan' saja. 
*Perbaikan:* Proses pengambilan `$freqCurrent` ditambahkan constraint `->whereIn('kategori', ['Prank', 'Pengaduan'])` agar konsisten dengan proses *training*.

2. **Ketiadaan Pengecekan Kelas Target Tunggal (Single Label Check):**
Library *Decision Tree* maupun algoritma lain berpotensi mengalami error (seperti *divide by zero* dalam algoritma pembelahan Node) manakala *dataset* untuk *training* hanya berisikan 1 varian label kategori saja (contoh: 100% data riwayat adalah 'Prank').
*Perbaikan:* Ditambahkan kode validasi `$uniqueLabels = array_unique($labels);` jika hanya ada 1 kelas data yang tersedia. Jika ini terjadi, algoritma tidak perlu membuang *resource* untuk melalui proses *training*, dan *helper* langsung mengembalikan satu-satunya kelas target tersebut (karena probabilitas/akurasinya mutlak 100%). Modifikasi pengamanan (*guard clause*) ini diterapkan pada seluruh fungsi: `predictKategori()`, `evaluateDecisionTree()`, dan `predictDistribusiDecisionTree()`.

###maksud dan tujuan

Tujuan utama dari penerapan **Machine Learning** pada aplikasi PrankBuster adalah untuk memberikan kemampuan cerdas dalam mengklasifikasikan secara otomatis setiap laporan panggilan baru yang masuk, apakah termasuk kategori **'Prank'** (telepon iseng/palsu) atau **'Pengaduan'** (laporan sah). Hal ini membantu operator meringankan beban penyaringan laporan usil secara manual.

**📌 Cara Kerja Machine Learning (Klasifikasi Decision Tree):**

1. **Pengumpulan Data (Training Data):** Sistem akan mengambil seluruh riwayat data panggilan sebelumnya di database yang telah dikonfirmasi dan dilabeli sebagai 'Prank' maupun 'Pengaduan'.
2. **Ekstraksi Fitur (Feature Extraction):** Algoritma mempelajari pola rekam jejak menggunakan 2 variabel numerik (fitur) utama:
   - `jumlah_panggilan`: Seberapa banyak kuantitas panggilan yang terjadi pada laporan tersebut.
   - `Frekuensi Nomor`: Seberapa sering nomor telepon pemanggil tersebut telah tercatat dalam sistem pada kasus-kasus terdahulu.
3. **Pelatihan (Training Phase):** Berdasarkan kumpulan data riwayat beserta fitur-fiturnya, algoritma `Decision Tree` (Pohon Keputusan) akan membangun sebuah model pola. Misalnya: *"Jika nomor X sudah melapor lebih dari 3 kali, dan jumlah panggilannya tinggi, kemungkinan besar itu adalah Prank"*.
4. **Prediksi (Prediction):** Ketika ada data laporan baru masuk (baik melalui Import PDF/Excel maupun form Entri Manual), sistem akan langsung membaca `jumlah_panggilan`-nya dan menghitung riwayat laporan nomor telepon tersebut secara real-time. Kedua nilai ini diumpankan ke model ML yang sudah dilatih, dan sistem akan otomatis memberikan "Lebel/Kategori" pada data baru tersebut sebagai 'Prank' atau 'Pengaduan' dengan tingkat obyektivitas yang mumpuni mengikuti tren historis.
