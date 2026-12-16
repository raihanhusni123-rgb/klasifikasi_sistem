<?php
$stats    = getDashboardStats();
$evaluasi = getLatestEvaluasi();

$baik        = countKlasifikasiByLabel('Baik');
$cukupBaik   = countKlasifikasiByLabel('Cukup Baik');
$kurangBaik  = countKlasifikasiByLabel('Kurang Baik');

$totalHasil = $baik + $cukupBaik + $kurangBaik;
?>

<div class="card no-print">
    <h3 class="card-title">Cetak Laporan</h3>

    <p>
        Halaman ini menampilkan ringkasan hasil klasifikasi perilaku driver ojek mahasiswa
        menggunakan metode Random Forest.
    </p>

    <br>

    <button onclick="window.print()" class="btn btn-primary">
        Cetak Laporan
    </button>
</div>

<br>

<div class="card report-area">

    <div class="report-header">
        <h2>Laporan Hasil Klasifikasi</h2>
        <p>
            Klasifikasi Perilaku Driver Ojek Mahasiswa di Universitas Malikussaleh
            Menggunakan Metode Random Forest
        </p>
    </div>

    <br>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Dataset</h3>
            <div class="value"><?= $stats['total_data']; ?></div>
        </div>

        <div class="stat-card">
            <h3>Baik</h3>
            <div class="value"><?= $baik; ?></div>
        </div>

        <div class="stat-card">
            <h3>Cukup Baik</h3>
            <div class="value"><?= $cukupBaik; ?></div>
        </div>

        <div class="stat-card">
            <h3>Kurang Baik</h3>
            <div class="value"><?= $kurangBaik; ?></div>
        </div>
    </div>

    <br>

    <div class="card-inner">
        <h3 class="card-title">Ringkasan Evaluasi Model</h3>

        <table>
            <tr>
                <th>Akurasi Model</th>
                <td><?= $evaluasi ? $evaluasi['accuracy'] . '%' : '-'; ?></td>
            </tr>
            <tr>
                <th>Precission</th>
                <td><?= $evaluasi ? $evaluasi['precision_score'] : '-'; ?></td>
            </tr>
            <tr>
                <th>Recall</th>
                <td><?= $evaluasi ? $evaluasi['recall_score'] : '-'; ?></td>
            </tr>
            <tr>
                <th>F1 Score</th>
                <td><?= $evaluasi ? $evaluasi['f1_score'] : '-'; ?></td>
            </tr>
        </table>
    </div>

    <br>

    <div class="card-inner">
        <h3 class="card-title">Distribusi Hasil Klasifikasi</h3>

        <div class="chart-bars">
            <?php
            $max = max($baik, $cukupBaik, $kurangBaik, 1);

            $items = [
                'Baik' => $baik,
                'Cukup Baik' => $cukupBaik,
                'Kurang Baik' => $kurangBaik
            ];

            foreach ($items as $label => $value):
                $percent = ($value / $max) * 100;
            ?>
                <div class="chart-row">
                    <div class="chart-label"><?= $label; ?></div>
                    <div class="chart-track">
                        <div class="chart-fill" style="width: <?= $percent; ?>%;"></div>
                    </div>
                    <div class="chart-value"><?= $value; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <br>

    <div class="card-inner">
        <h3 class="card-title">Data Hasil Klasifikasi</h3>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Responden</th>
                        <th>Hasil Klasifikasi</th>
                        <th>Confidence</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $hasil = getAllHasilKlasifikasi();

                    if ($hasil && mysqli_num_rows($hasil) > 0):
                        while ($row = mysqli_fetch_assoc($hasil)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_driver'] ?? '-'); ?></td>
                            <td><strong><?= $row['hasil_klasifikasi']; ?></strong></td>
                            <td><?= $row['confidence'] !== null ? $row['confidence'] . '%' : '-'; ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Belum ada hasil klasifikasi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>