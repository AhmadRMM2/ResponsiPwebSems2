document
  .getElementById("formReservasi")
  .addEventListener("submit", function (event) {
    // 1. Ambil nilai value input form murni (.trim() untuk memotong spasi kosong)
    const namaPemilik = document.getElementById("nama_pemilik").value.trim();
    const namaHewan = document.getElementById("nama_hewan").value.trim();
    const tglBooking = document.getElementById("tgl_booking").value.trim();

    // 2. Ambil elemen penampung error DOM manipulasi
    const errPemilik = document.getElementById("err_nama_pemilik");
    const errHewan = document.getElementById("err_nama_hewan");
    const errTanggal = document.getElementById("err_tgl_booking");

    // Flag status validasi awal
    let isFormValid = true;

    // 3. Validasi Kondisi Lapangan: Nama Pemilik
    if (namaPemilik === "") {
      errPemilik.style.display = "block"; // Munculkan text error via DOM
      isFormValid = false;
    } else {
      errPemilik.style.display = "none"; // Sembunyikan jika lolos
    }

    // 4. Validasi Kondisi Lapangan: Nama Hewan
    if (namaHewan === "") {
      errHewan.style.display = "block";
      isFormValid = false;
    } else {
      errHewan.style.display = "none";
    }

    // 5. Validasi Kondisi Lapangan: Tanggal Booking
    if (tglBooking === "") {
      errTanggal.style.display = "block";
      isFormValid = false;
    } else {
      errTanggal.style.display = "none";
    }

    // Jika status validasi salah satu bernilai FALSE, hentikan proses submit form browser
    if (!isFormValid) {
      event.preventDefault();
    }
  });
