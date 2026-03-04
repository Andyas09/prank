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
