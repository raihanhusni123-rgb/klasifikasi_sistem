<div class="card">

    <h3 class="card-title">Dataset Data Latih</h3>


    <!-- =========================================
         TOOLBAR DATASET
         ========================================= -->

    <div class="dataset-toolbar no-print">

        <div class="dataset-toolbar-group">

            <!-- EXPORT CSV -->
            <a
                class="btn btn-success dataset-action"
                href="<?= base_url('admin/ajax/dataset.php?action=export'); ?>"
            >
                &#8595; Export CSV
            </a>


            <!-- IMPORT CSV -->
            <form
                id="formImportDataset"
                class="dataset-import"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="action"
                    value="import"
                >


                <label
                    for="fileImportDataset"
                    class="dataset-file-picker"
                >
                    <span id="datasetFileName">
                        Pilih file CSV
                    </span>
                </label>


                <input
                    id="fileImportDataset"
                    type="file"
                    name="file_dataset"
                    accept=".csv,text/csv"
                    required
                >


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    &#8593; Import CSV
                </button>

            </form>

        </div>


        <!-- HAPUS SEMUA -->
        <button
            id="btnDeleteAllDataset"
            type="button"
            class="btn btn-danger"
        >
            Hapus Semua
        </button>

    </div>


    <!-- =========================================
         ALERT
         ========================================= -->

    <div
        id="alertDataset"
        class="dataset-alert"
        aria-live="polite"
    ></div>


    <!-- =========================================
         KETERANGAN DATA LATIH
         ========================================= -->

    <div class="dataset-info">

        <strong>Data Latih</strong>
    </div>


    <!-- =========================================
         TABEL DATA LATIH
         ========================================= -->

    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Driver</th>
                    <th>Kondisi</th>
                    <th>Waktu</th>
                    <th>Sikap</th>
                    <th>Kenyamanan</th>
                    <th>Komunikasi</th>
                    <th>Harga</th>
                    <th>Keamanan</th>
                    <th>Aturan</th>
                    <th>Kendaraan</th>
                    <th>Label</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

            <?php

            /*
             * =====================================
             * DATA LATIH
             * =====================================
             *
             * 400 data pertama berdasarkan ID
             */

            $queryTrain = mysqli_query(
                $conn,
                "SELECT *
                 FROM tbl_kuesioner
                 ORDER BY id ASC
                 LIMIT 400"
            );


            $noTrain = 1;


            if (
                $queryTrain &&
                mysqli_num_rows($queryTrain) > 0
            ):

                while (
                    $row = mysqli_fetch_assoc($queryTrain)
                ):

            ?>

                <tr>

                    <!-- NO -->
                    <td>
                        <?= $noTrain++; ?>
                    </td>


                    <!-- NAMA DRIVER -->
                    <td>
                        <?= htmlspecialchars(
                            $row['nama_driver']
                        ); ?>
                    </td>


                    <!-- KONDISI -->
                    <td>
                        <?= $row['kondisi_driver']; ?>
                    </td>


                    <!-- WAKTU -->
                    <td>
                        <?= $row['ketepatan_waktu']; ?>
                    </td>


                    <!-- SIKAP -->
                    <td>
                        <?= $row['sikap_driver']; ?>
                    </td>


                    <!-- KENYAMANAN -->
                    <td>
                        <?= $row['kenyamanan_berkendara']; ?>
                    </td>


                    <!-- KOMUNIKASI -->
                    <td>
                        <?= $row['komunikasi']; ?>
                    </td>


                    <!-- HARGA -->
                    <td>
                        <?= $row['harga']; ?>
                    </td>


                    <!-- KEAMANAN -->
                    <td>
                        <?= $row['keamanan_berkendara']; ?>
                    </td>


                    <!-- ATURAN -->
                    <td>
                        <?= $row['aturan_berkendara']; ?>
                    </td>


                    <!-- KENDARAAN -->
                    <td>
                        <?= $row['kondisi_kendaraan']; ?>
                    </td>


                    <!-- LABEL -->
                    <td>
                        <strong>
                            <?= $row['label'] ?: '-'; ?>
                        </strong>
                    </td>


                    <!-- TANGGAL -->
                    <td>
                        <?= date(
                            'd/m/Y H:i',
                            strtotime(
                                $row['created_at']
                            )
                        ); ?>
                    </td>


                    <!-- AKSI -->
                    <td>

                        <button
                            class="btn btn-danger btn-sm btn-delete-dataset"
                            data-id="<?= $row['id']; ?>"
                        >
                            Hapus
                        </button>

                    </td>

                </tr>


            <?php

                endwhile;

            else:

            ?>

                <tr>

                    <td
                        colspan="14"
                        style="text-align:center;"
                    >
                        Belum ada data latih.
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>