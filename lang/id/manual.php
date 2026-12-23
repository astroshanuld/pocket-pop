<?php
return [
    [
    'title' => 'Bulan pertama',
    'topics' => [
    'Mulai mencatat' => 'Buka menu kelinci → Pengaturan. Pilih bahasa, tampilan dan mata uang, lalu simpan. Di Rencana, pilih bulan dan masukkan anggaran RM 2.000. Di Ringkasan, pilih Tambah catatan dan periksa tanggal.',
    'Pilih Pengeluaran dan MYR. Masukkan kopi 8.50 dan roti 6.00 sebagai dua item dari satu kafe. Simpan dan periksa jurnal. Jika ini satu-satunya struk, sisa anggaran RM 1.985,50.' => 'Navigasi',
],
],
    [
    'title' => 'Anggaran dan mata uang',
    'topics' => [
    'Anggaran bulanan' => 'Di Rencana pilih bulan, isi anggaran belanja struk dan perkiraan pendapatan dalam MYR, lalu simpan. Anggaran kosong atau nol berarti belum diatur. Catat gaji sebenarnya sebagai Pendapatan.',
    'Kurs IDR ke MYR' => 'Isi rupiah per RM 1. Dengan kurs 4000, Rp176.590 menjadi RM 44,15. Setiap item dibulatkan ke sen terdekat. Mengubah kurs menghitung ulang bulan itu dan laporan tahunan tanpa mengubah harga asli.',
],
],
    [
    'title' => 'Jenis catatan',
    'topics' => [
    'Pengeluaran dan pendapatan' => 'Gunakan Pengeluaran untuk belanja dan Pendapatan untuk gaji. Isi nominal positif. Masukkan tagihan rutin di Tagihan agar tidak mengurangi anggaran struk.',
    'Transfer dan pengembalian dana' => 'Isi ulang dompet RM 100 adalah Transfer. Makan RM 12 adalah Pengeluaran. Hanya RM 12 dihitung. Jika toko mengembalikan uang, simpan struk awal dan buat Pengembalian dana pada tanggal uang diterima.',
],
],
    [
    'title' => 'Struk dan jurnal',
    'topics' => [
    'Tambah item' => 'Gunakan satu catatan per tanggal, toko, jenis dan mata uang. Masukkan deskripsi, kategori dan harga total tiap baris. Untuk dua minuman seharga RM 3 per gelas, isi 6.00. Tambahkan pajak terpisah jika perlu. Kurangi diskon dari harga barang. Periksa total sebelum menyimpan.',
    'Cari, ubah atau hapus' => 'Pilih bulan di Jurnal, cari nama toko atau kategori dan buka struk. Gunakan kategori yang konsisten. Hapus satu baris lalu simpan, atau pilih Hapus catatan untuk menghapus seluruh struk beserta klaimnya. Tindakan ini tidak dapat dibatalkan.',
],
],
    [
    'title' => 'Penggantian biaya',
    'topics' => [
    'Ajukan klaim' => 'Pada item Pengeluaran, pilih Tertunda. Setelah dibayar, buka kembali, pilih Diterima dan isi tanggal. Jika kosong, tanggal hari ini digunakan. Biaya dikurangi dari bulan pembelian. Klaim Ditolak tetap menjadi pengeluaran.',
    'Klaim sebagian' => 'Pisahkan makan RM 80 menjadi RM 50 pribadi dan RM 30 yang diklaim. Tandai hanya baris RM 30. Jangan masukkan lagi sebagai pendapatan atau pengembalian dana.',
],
],
    [
    'title' => 'Tagihan rutin',
    'topics' => [
    'Mulai dan bayar' => 'Pilih bulan pertama di Tagihan. Isi nama, mata uang, jumlah biasa dan tanggal jatuh tempo 1–31. Klik Mulai. Jika tanggal tidak tersedia, sistem memakai hari terakhir bulan itu. Buka tagihan, sesuaikan nominal, pilih Lunas, isi tanggal pembayaran dan perbarui. Jangan catat lagi di jurnal.',
    'Lewati atau hentikan' => 'Pilih Dilewati untuk mengecualikan satu bulan. Untuk mengakhiri seri, pilih bulan terakhir lalu Hentikan setelah bulan ini. Tagihan mendatang yang belum dibayar akan dihapus. Untuk harga tetap baru, mulai seri baru bulan berikutnya.',
],
],
    [
    'title' => 'Impor CSV',
    'topics' => [
    'Siapkan file' => 'Unduh templat, ganti contoh dan simpan CSV UTF-8 dengan pemisah koma. Maksimal 1 MB dan 500 baris item. Hapus subtotal. Semua baris menjadi pengeluaran, termasuk kategori tagihan. Pisahkan transfer, pendapatan dan tagihan rutin sebelum mengimpor.',
    'Kolom dan ID struk' => 'Pertahankan nama kolom. Ulangi receipt_id, date, merchant dan currency untuk satu struk, maksimal 100 item. Kosongkan ID untuk satu struk per baris. Gunakan YYYY-MM-DD, mata uang MYR atau IDR dan harga positif tanpa simbol atau pemisah ribuan.',
    'Pratinjau dan duplikat' => 'Periksa total tiap mata uang. Sistem melewati struk yang cocok berdasarkan tanggal, toko, mata uang, deskripsi, kategori dan nominal. Konfirmasi dalam 15 menit. Jurnal membuka bulan terbaru. Tambahkan klaim secara manual.',
],
],
    [
    'title' => 'Memahami total',
    'topics' => [
    'Tampilkan nilai' => 'Pilih bulan, lalu tekan ikon mata di samping pengeluaran bersih, pemasukan atau tagihan tersisa. Tekan lagi untuk menyembunyikan. Saat halaman dimuat ulang, nilainya tersembunyi kembali.',
    'Contoh perhitungan' => 'Struk RM500 + tagihan lunas RM500 − pengembalian RM20 − klaim diterima RM30 = RM950. Tambahkan tagihan belum lunas RM100 untuk proyeksi RM1.050. Sisa anggaran struk RM2.000 adalah RM1.500.',
],
],
    [
    'title' => 'Laporan dan PDF',
    'topics' => [
    'Pilih periode' => 'Buka laporan bulanan untuk memeriksa transaksi dan tagihan. Pilih laporan tahunan dan tahun untuk membandingkan bulan. Periksa nilai tukar tiap bulan jika total berbeda.',
    'Unduh salinan' => 'Atur bahasa PDF di pengaturan, simpan, lalu kembali ke laporan dan unduh PDF. Periksa nama dan periode sebelum membagikan. PDF berisi nilai lengkap.',
],
],
    [
    'title' => 'Profil dan kata sandi',
    'topics' => [
    'Edit profil' => 'Tekan avatar, buka profil, perbarui nama, nama pengguna atau email, lalu simpan. Nama tercetak di laporan baru.',
    'Ubah kata sandi' => 'Dari profil, buka perubahan kata sandi. Masukkan sandi lama dan ulangi sandi baru untuk konfirmasi. Gunakan minimal 8 karakter dengan huruf besar, angka dan simbol. Keluar setelah menggunakan perangkat bersama.',
],
],
    [
    'title' => 'Pengaturan',
    'topics' => [
    'Dua pilihan bahasa' => 'Tekan avatar dan buka Pengaturan. Pilih bahasa antarmuka dan bahasa laporan PDF secara terpisah, lalu simpan. Keduanya awalnya menggunakan bahasa Inggris. Pilihan PDF berlaku untuk ekspor bulanan dan tahunan berikutnya. Isi transaksi tetap sama.',
    'Tampilan dan mata uang' => 'Pilih terang, gelap atau ikuti sistem. Atur MYR atau IDR untuk transaksi dan tagihan baru. Simpan pengaturan. Transaksi lama tetap dalam mata uang asal.',
],
],
    [
    'title' => 'Pemecahan masalah',
    'topics' => [
    'Transaksi tidak terlihat' => 'Hapus pencarian jurnal dan periksa bulan transaksi. Ringkasan hanya menampilkan lima transaksi terbaru. Setelah impor, periksa jumlah yang dilewati.',
    'Bahasa PDF belum berubah' => 'Periksa pilihan bahasa laporan, simpan dan unduh ulang. PDF lama, nama toko, kategori serta catatan tidak diterjemahkan.',
],
],
];
