<?php
// =========================================================================
// [FITUR 3] LOGIKA PHP NATIVE: HIT COUNTER TRAFIK
// =========================================================================
$views_file = "views_klinik.txt";

// Jika file counter belum ada, buat baru dan inisialisasi dengan angka 0
if (!file_exists($views_file)) {
    file_put_contents($views_file, "0");
}

// Baca total hit, inkremen nilainya, lalu simpan kembali
$total_views = (int)file_get_contents($views_file);
$total_views++;
file_put_contents($views_file, $total_views);


// =========================================================================
// [FITUR 3] LOGIKA PHP NATIVE: PROSES PENULISAN DATA RESERVASI KE FILE
// =========================================================================
$pesan_sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data form dan bersihkan dari tag HTML berbahaya
    $nama_pemilik = strip_tags(trim($_POST['nama_pemilik']));
    $nama_hewan   = strip_tags(trim($_POST['nama_hewan']));
    $jenis_hewan  = strip_tags(trim($_POST['jenis_hewan']));
    $tgl_booking  = strip_tags(trim($_POST['tgl_booking']));

    // Validasi double-check di sisi server (Server-side Validation)
    if (!empty($nama_pemilik) && !empty($nama_hewan) && !empty($tgl_booking)) {
        $booking_file = "booking_klinik.txt";
        
        // Format baris log yang akan disimpan ke dalam file teks
        $data_baris = sprintf("[%s] Pemilik: %s | Hewan: %s (%s)\n", $tgl_booking, $nama_pemilik, $nama_hewan, $jenis_hewan);
        
        // Simpan data ke booking_klinik.txt (FILE_APPEND agar data baru tidak menimpa data lama)
        file_put_contents($booking_file, $data_baris, FILE_APPEND);
        
        // Set notifikasi sukses untuk ditampilkan ke user
        $pesan_sukses = "Reservasi atas nama <strong>" . htmlspecialchars($nama_pemilik) . "</strong> berhasil disimpan ke sistem!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawDocs: Reservasi Klinik Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>PawDocs</h1>
        <p>Platform Reservasi & Layanan Medis Klinik Hewan Terpercaya</p>
    </header>

    <div class="container">
        
        <div class="counter-box">
            📊 <strong>Total Kunjungan Halaman Utama:</strong> <?php echo $total_views; ?> Pengunjung.
        </div>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert-sukses"><?php echo $pesan_sukses; ?></div>
        <?php endif; ?>

        <section>
            <h2>Katalog Layanan Medis</h2>
            <div class="katalog-grid">
                
                <div class="katalog-card">
                    <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=500" alt="Vaksinasi Hewan">
                    <div class="katalog-info">
                        <h3>Vaksinasi & Imunisasi</h3>
                        <p><strong>Fasilitas/Tindakan:</strong> Pemberian vaksin core/non-core, pemeriksaan berat badan, cek suhu digital, gratis vitamin daya tahan tubuh.</p>
                        <span class="biaya">Estimasi Biaya: Rp 150.000</span>
                    </div>
                </div>

                <div class="katalog-card">
                    <img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?w=500" alt="Bedah Steril">
                    <div class="katalog-info">
                        <h3>Sterilisasi & Bedah Minor</h3>
                        <p><strong>Fasilitas/Tindakan:</strong> Operasi steril kucing/anjing, penjahitan luka luar, pembersihan karang gigi (scalling) dengan anestesi gas berstandar aman.</p>
                        <span class="biaya">Estimasi Biaya: Rp 750.000</span>
                    </div>
                </div>

                <div class="katalog-card">
                    <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=500" alt="Check Up Dokter">
                    <div class="katalog-info">
                        <h3>General Check-Up</h3>
                        <p><strong>Fasilitas/Tindakan:</strong> Konsultasi tatap muka bersama dokter hewan, cek darah laboratorium, penanganan infeksi jamur, scabies, dan kutu kulit.</p>
                        <span class="biaya">Estimasi Biaya: Rp 120.000</span>
                    </div>
                </div>

            </div>
        </section>

        <section class="form-section">
            <h2>Form Pendaftaran Reservasi Dokter</h2>
            <form id="formReservasi" method="POST" action="">
                
                <div class="form-group">
                    <label for="nama_pemilik">Nama Pemilik *</label>
                    <input type="text" id="nama_pemilik" name="nama_pemilik" placeholder="Masukkan nama lengkap Anda">
                    <div class="error-message" id="err_nama_pemilik">⚠️ Nama pemilik wajib diisi dan tidak boleh kosong!</div>
                </div>

                <div class="form-group">
                    <label for="nama_hewan">Nama Hewan *</label>
                    <input type="text" id="nama_hewan" name="nama_hewan" placeholder="Nama panggilan hewan peliharaan">
                    <div class="error-message" id="err_nama_hewan">⚠️ Nama hewan wajib diisi dan tidak boleh kosong!</div>
                </div>

                <div class="form-group">
                    <label for="jenis_hewan">Jenis Hewan</label>
                    <select id="jenis_hewan" name="jenis_hewan">
                        <option value="Kucing">Kucing</option>
                        <option value="Anjing">Anjing</option>
                        <option value="Burung">Burung</option>
                        <option value="Kelinci">Kelinci</option>
                        <option value="Reptil/Lainnya">Reptil / Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tgl_booking">Tanggal Booking *</label>
                    <input type="date" id="tgl_booking" name="tgl_booking">
                    <div class="error-message" id="err_tgl_booking">⚠️ Silakan pilih tanggal kunjungan booking klinik!</div>
                </div>

                <button type="submit">Kirim Data Reservasi</button>
            </form>
        </section>

    </div>
<script src="script.js"></script>

</body>
</html>