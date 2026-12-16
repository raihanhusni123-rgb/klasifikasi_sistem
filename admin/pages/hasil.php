<?php

$query = mysqli_query($conn, "
    SELECT 
        h.*,
        k.nama_driver
    FROM tbl_hasil_kuisioner_baru h
    LEFT JOIN tbl_kuesioner_baru k
        ON h.kuesioner_baru_id = k.id
    ORDER BY h.id DESC
");

?>

<div class="card">

    <h3 class="card-title">Hasil Klasifikasi</h3>

    <?php if ($query && mysqli_num_rows($query) > 0): ?>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Hasil Klasifikasi</th>
                        <th>Confidence</th>
                        <th>Baik</th>
                        <th>Cukup Baik</th>
                        <th>Kurang Baik</th>
                        <th>Tanggal Proses</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($query)):
                    ?>

                        <tr>

                            <!-- Nomor -->
                            <td>
                                <?= $no++; ?>
                            </td>

                            <!-- Nama -->
                            <td>
                                <?= htmlspecialchars($row['nama_driver'] ?? '-'); ?>
                            </td>

                            <!-- Hasil Klasifikasi -->
                            <td>
                                <strong>
                                    <?= htmlspecialchars(
                                        $row['hasil_klasifikasi'] ?? '-'
                                    ); ?>
                                </strong>
                            </td>

                            <!-- Confidence -->
                            <td>
                                <?= number_format(
                                    (float)($row['confidence'] ?? 0),
                                    2
                                ); ?>%
                            </td>

                            <!-- Probabilitas Baik -->
                            <td>
                                <?= htmlspecialchars(
                                    $row['baik'] ?? '0'
                                ); ?>%
                            </td>

                            <!-- Probabilitas Cukup Baik -->
                            <td>
                                <?= htmlspecialchars(
                                    $row['cukup_baik'] ?? '0'
                                ); ?>%
                            </td>

                            <!-- Probabilitas Kurang Baik -->
                            <td>
                                <?= htmlspecialchars(
                                    $row['kurang_baik'] ?? '0'
                                ); ?>%
                            </td>

                            <!-- Tanggal Proses -->
                            <td>
                                <?= htmlspecialchars(
                                    $row['tanggal_proses'] ?? '-'
                                ); ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p>
            Belum ada hasil klasifikasi.
        </p>

    <?php endif; ?>

</div>