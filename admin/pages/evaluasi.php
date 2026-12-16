<?php
$evaluasi = getLatestEvaluasi();
?>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Akurasi Model</h3>
        <div class="value">
            <?= $evaluasi ? $evaluasi['accuracy'] . '%' : '0%'; ?>
        </div>
    </div>

    <div class="stat-card">
        <h3>Precission</h3>
        <div class="value">
            <?= $evaluasi ? $evaluasi['precision_score'] : 0; ?>
        </div>
    </div>

    <div class="stat-card">
        <h3>Recall</h3>
        <div class="value">
            <?= $evaluasi ? $evaluasi['recall_score'] : 0; ?>
        </div>
    </div>

    <div class="stat-card">
        <h3>F1-Score</h3>
        <div class="value">
            <?= $evaluasi ? $evaluasi['f1_score'] : 0; ?>
        </div>
    </div>
</div>

<br>

<div class="card">
    <h3 class="card-title">Confusion Matrix</h3>

    <?php if ($evaluasi): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Matrix</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>True Positive</td>
                        <td><?= $evaluasi['true_positive']; ?></td>
                    </tr>
                    <tr>
                        <td>True Negative</td>
                        <td><?= $evaluasi['true_negative']; ?></td>
                    </tr>
                    <tr>
                        <td>False Positive</td>
                        <td><?= $evaluasi['false_positive']; ?></td>
                    </tr>
                    <tr>
                        <td>False Negative</td>
                        <td><?= $evaluasi['false_negative']; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>Belum ada data evaluasi. Silakan jalankan proses klasifikasi terlebih dahulu.</p>
    <?php endif; ?>
</div>

<br>

<div class="card">
    <h3 class="card-title">Keterangan Evaluasi</h3>

    <p>
        Evaluasi model digunakan untuk mengetahui performa metode Random Forest
        dalam mengklasifikasikan perilaku driver ojek mahasiswa.
    </p>

    <br>

    <p>
        Nilai akurasi menunjukkan persentase prediksi benar dibandingkan
        seluruh data testing yang digunakan.
    </p>
</div>