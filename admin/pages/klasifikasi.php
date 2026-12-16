<div class="card">
    <h3 class="card-title">Proses Klasifikasi Random Forest</h3>

    <p>
        Klik tombol di bawah untuk menjalankan proses training dan klasifikasi
        menggunakan metode Random Forest berdasarkan dataset kuesioner.
    </p>

    <br>

    <button id="btnProsesKlasifikasi" class="btn btn-primary">
        Proses Klasifikasi
    </button>
</div>

<br>

<div id="alertKlasifikasi"></div>

<div id="terminalCard" class="card terminal-card" style="display:none;">
    <h3 class="card-title">Terminal Random Forest</h3>

    <div id="rfTerminal" class="rf-terminal"></div>
</div>

<br>

<div class="card">
    <h3 class="card-title">Hasil Klasifikasi</h3>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Driver</th>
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