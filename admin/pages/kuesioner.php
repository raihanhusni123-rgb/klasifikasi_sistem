<?php
$query = mysqli_query($conn, "
    SELECT
        id,
        nama_driver,
        kondisi_driver,
        ketepatan_waktu,
        sikap_driver,
        kenyamanan_berkendara,
        komunikasi,
        harga,
        keamanan_berkendara,
        aturan_berkendara,
        kondisi_kendaraan
    FROM tbl_kuesioner_baru
    ORDER BY id DESC
");

if (!$query) {
    die("QUERY ERROR: " . mysqli_error($conn));
}
?>


<!-- =====================================================
     FORM PENILAIAN DRIVER
     FORM TERSEMBUNYI SEBELUM TOMBOL TAMBAH DATA DIKLIK
     ===================================================== -->

<div class="driver-form" id="formPenilaian" style="display: none;">

    <form action="proses.php" method="POST">

        <!-- =================================================
             DATA DRIVER
             ================================================= -->

        <div class="form-section">

            <div class="section-title">

                <div class="section-icon">
                    👤
                </div>

                <div>
                    <h2>Data Responden</h2>
                    <p>Masukkan informasi driver yang akan dinilai</p>
                </div>

            </div>


            <div class="driver-box">

                <div class="form-group">

                    <label for="nama_driver">
                        Nama Responden
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_driver"
                        name="nama_driver"
                        placeholder="Masukkan nama Anda"
                        autocomplete="off"
                        required
                    >

                </div>

            </div>

        </div>


        <!-- =================================================
             SKALA PENILAIAN
             ================================================= -->

        <div class="form-section">

            <div class="scale-info">

                <div class="scale-info-title">
                    📊
                    <span>Skala Penilaian</span>
                </div>


                <div class="scale-list">

                    <div class="scale-item">
                        <strong>1</strong>
                        <span>Sangat Buruk</span>
                    </div>

                    <div class="scale-item">
                        <strong>2</strong>
                        <span>Buruk</span>
                    </div>

                    <div class="scale-item">
                        <strong>3</strong>
                        <span>Cukup</span>
                    </div>

                    <div class="scale-item">
                        <strong>4</strong>
                        <span>Baik</span>
                    </div>

                    <div class="scale-item">
                        <strong>5</strong>
                        <span>Sangat Baik</span>
                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             PENILAIAN PERILAKU DRIVER
             ================================================= -->

        <div class="form-section">

            <div class="section-title">

                <div class="section-icon">
                    📋
                </div>

                <div>
                    <h2>Penilaian Perilaku Driver</h2>
                    <p>Pilih nilai untuk setiap variabel penilaian</p>
                </div>

            </div>


            <div class="question-grid">


                <!-- =================================================
                     1. KONDISI DRIVER
                     ================================================= -->

                <div class="form-group">

                    <label for="kondisi_driver">
                        Kondisi Driver
                        <span class="required">*</span>
                    </label>

                    <select
                        id="kondisi_driver"
                        name="kondisi_driver"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     2. KETEPATAN WAKTU
                     ================================================= -->

                <div class="form-group">

                    <label for="ketepatan_waktu">
                        Ketepatan Waktu
                        <span class="required">*</span>
                    </label>

                    <select
                        id="ketepatan_waktu"
                        name="ketepatan_waktu"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     3. SIKAP DRIVER
                     ================================================= -->

                <div class="form-group">

                    <label for="sikap_driver">
                        Sikap Driver
                        <span class="required">*</span>
                    </label>

                    <select
                        id="sikap_driver"
                        name="sikap_driver"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     4. KENYAMANAN BERKENDARA
                     ================================================= -->

                <div class="form-group">

                    <label for="kenyamanan_berkendara">
                        Kenyamanan Berkendara
                        <span class="required">*</span>
                    </label>

                    <select
                        id="kenyamanan_berkendara"
                        name="kenyamanan_berkendara"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     5. KOMUNIKASI
                     ================================================= -->

                <div class="form-group">

                    <label for="komunikasi">
                        Komunikasi
                        <span class="required">*</span>
                    </label>

                    <select
                        id="komunikasi"
                        name="komunikasi"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     6. HARGA
                     ================================================= -->

                <div class="form-group">

                    <label for="harga">
                        Harga
                        <span class="required">*</span>
                    </label>

                    <select
                        id="harga"
                        name="harga"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     7. KEAMANAN BERKENDARA
                     ================================================= -->

                <div class="form-group">

                    <label for="keamanan_berkendara">
                        Keamanan Berkendara
                        <span class="required">*</span>
                    </label>

                    <select
                        id="keamanan_berkendara"
                        name="keamanan_berkendara"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     8. ATURAN BERKENDARA
                     ================================================= -->

                <div class="form-group">

                    <label for="aturan_berkendara">
                        Aturan Berkendara
                        <span class="required">*</span>
                    </label>

                    <select
                        id="aturan_berkendara"
                        name="aturan_berkendara"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>


                <!-- =================================================
                     9. KONDISI KENDARAAN
                     ================================================= -->

                <div class="form-group">

                    <label for="kondisi_kendaraan">
                        Kondisi Kendaraan
                        <span class="required">*</span>
                    </label>

                    <select
                        id="kondisi_kendaraan"
                        name="kondisi_kendaraan"
                        required
                    >

                        <option value="">Pilih nilai</option>

                        <option value="1">
                            1 - Sangat Buruk
                        </option>

                        <option value="2">
                            2 - Buruk
                        </option>

                        <option value="3">
                            3 - Cukup
                        </option>

                        <option value="4">
                            4 - Baik
                        </option>

                        <option value="5">
                            5 - Sangat Baik
                        </option>

                    </select>

                </div>

            </div>

        </div>


        <!-- =================================================
             BUTTON
             ================================================= -->

        <div class="submit-area">

            <p class="submit-description">
                Pastikan seluruh penilaian telah diisi
                sebelum melakukan klasifikasi.
            </p>


            <div class="submit-buttons">

                <button
                    type="button"
                    class="btn-batal"
                    onclick="sembunyikanForm()"
                >
                    ✕
                    <span>Batal</span>
                </button>


                <button
                    type="submit"
                    class="btn-klasifikasi"
                >
                    🔍
                    <span>Klasifikasi Driver</span>
                </button>

            </div>

        </div>

    </form>

</div>



<!-- =====================================================
     DATA HASIL KUESIONER
     ===================================================== -->

<div class="card">

    <!-- HEADER TABEL -->

    <div class="table-header">

        <h3 class="card-title">
            Data Hasil Kuesioner
        </h3>


        <button
            type="button"
            class="btn-tambah-data"
            onclick="tampilkanForm()"
        >
            + Tambah Data
        </button>

    </div>


    <?php if (mysqli_num_rows($query) > 0): ?>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama Responden</th>
                        <th>Kondisi Driver</th>
                        <th>Ketepatan Waktu</th>
                        <th>Sikap Driver</th>
                        <th>Kenyamanan Berkendara</th>
                        <th>Komunikasi</th>
                        <th>Harga</th>
                        <th>Keamanan Berkendara</th>
                        <th>Aturan Berkendara</th>
                        <th>Kondisi Kendaraan</th>
                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    <?php
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($query)):
                    ?>

                        <tr>

                            <td>
                                <?= $no++; ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['nama_driver']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['kondisi_driver']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['ketepatan_waktu']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['sikap_driver']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['kenyamanan_berkendara']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['komunikasi']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['harga']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['keamanan_berkendara']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['aturan_berkendara']); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars($row['kondisi_kendaraan']); ?>
                            </td>


                            <td>

                                <a
                                    href="ajax/hapus_kuesioner_baru.php?id=<?= (int)$row['id']; ?>"
                                    class="btn-delete"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data kuesioner ini?');"
                                >
                                    Hapus
                                </a>

                            </td>

                        </tr>


                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>


    <?php else: ?>

        <p>
            Belum ada data kuesioner.
        </p>

    <?php endif; ?>

</div>



<!-- =====================================================
     JAVASCRIPT FORM
     ===================================================== -->

<script>

function tampilkanForm() {

    const form = document.getElementById('formPenilaian');

    if (!form) {
        return;
    }

    form.style.display = 'block';

    form.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });

}


function sembunyikanForm() {

    const form = document.getElementById('formPenilaian');

    if (!form) {
        return;
    }

    form.style.display = 'none';

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}

</script>