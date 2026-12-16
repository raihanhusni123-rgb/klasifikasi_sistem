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


    <div>

        <!-- REFRESH -->
        <button
            type="button"
            class="btn btn-secondary"
            onclick="window.location.reload();"
        >
            ↻ Refresh
        </button>


        <!-- HAPUS SEMUA -->
        <button
            id="btnDeleteAllDataset"
            type="button"
            class="btn btn-danger"
        >
            Hapus Semua
        </button>

    </div>

</div>


<!-- =========================================
     DATASET TABS
     ========================================= -->

<div class="dataset-tabs">

    <button
        type="button"
        class="dataset-tab active"
        data-tab="dataLatih"
    >
        Data Latih

        <span class="tab-badge">
            400 Data
        </span>

    </button>


    <button
        type="button"
        class="dataset-tab"
        data-tab="dataUji"
    >
        Data Uji

        <span class="tab-badge">
            100 Data
        </span>

    </button>

</div>


<?php

/*
|--------------------------------------------------------------------------
| MEMBACA TEST IDS
|--------------------------------------------------------------------------
*/

$testIds = [];

$testIdsFile =
    __DIR__ . '/../python/test_ids.json';


/*
|--------------------------------------------------------------------------
| AMBIL ID YANG BENAR-BENAR ADA DI DATABASE
|--------------------------------------------------------------------------
*/

$databaseIds = [];


$resultAllIds = mysqli_query(
    $conn,
    "SELECT id
     FROM tbl_kuesioner
     WHERE label IS NOT NULL
     AND label != ''
     ORDER BY id ASC"
);


if ($resultAllIds) {

    while (
        $idRow = mysqli_fetch_assoc(
            $resultAllIds
        )
    ) {

        $databaseIds[] =
            (int) $idRow['id'];
    }

}


/*
|--------------------------------------------------------------------------
| BACA test_ids.json
|--------------------------------------------------------------------------
*/

$jsonValid = false;


if (file_exists($testIdsFile)) {

    $jsonContent =
        file_get_contents(
            $testIdsFile
        );


    $jsonData =
        json_decode(
            $jsonContent,
            true
        );


    if (
        is_array($jsonData) &&
        isset($jsonData['test_ids']) &&
        is_array($jsonData['test_ids'])
    ) {

        $candidateIds =
            array_values(
                array_unique(
                    array_map(
                        'intval',
                        $jsonData['test_ids']
                    )
                )
            );


        /*
        ------------------------------------------------------
        Harus tepat 100 ID
        ------------------------------------------------------
        */

        if (
            count($candidateIds) === 100
        ) {

            $jsonValid = true;


            /*
            --------------------------------------------------
            Pastikan setiap ID ada di database
            --------------------------------------------------
            */

            foreach (
                $candidateIds as $candidateId
            ) {

                if (
                    !in_array(
                        $candidateId,
                        $databaseIds,
                        true
                    )
                ) {

                    $jsonValid = false;

                    break;
                }

            }


            if ($jsonValid) {

                $testIds =
                    $candidateIds;
            }

        }

    }

}


/*
|--------------------------------------------------------------------------
| JIKA TEST IDS TIDAK VALID
| BUAT ULANG DARI ID DATABASE
|--------------------------------------------------------------------------
*/

if (
    !$jsonValid &&
    count($databaseIds) === 500
) {

    /*
    Seed 42
    */

    mt_srand(42);


    /*
    Acak ID database
    */

    shuffle($databaseIds);


    /*
    Ambil 100 ID untuk testing
    */

    $testIds =
        array_slice(
            $databaseIds,
            0,
            100
        );


    /*
    Urutkan
    */

    sort($testIds);


    /*
    Buat data JSON
    */

    $newTestData = [

        'total_dataset' => 500,

        'training_data' => 400,

        'testing_data' => 100,

        'random_state' => 42,

        'test_ids' => $testIds

    ];


    /*
    Simpan JSON
    */

    file_put_contents(
        $testIdsFile,

        json_encode(
            $newTestData,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE
        ),

        LOCK_EX
    );

}


/*
|--------------------------------------------------------------------------
| BUAT STRING ID UNTUK SQL
|--------------------------------------------------------------------------
*/

$safeTestIds = '';


if (!empty($testIds)) {

    $safeTestIds =
        implode(
            ',',
            array_map(
                'intval',
                $testIds
            )
        );

}


/*
|--------------------------------------------------------------------------
| JUMLAH DATA
|--------------------------------------------------------------------------
*/

$totalDataset =
    count($databaseIds);


$totalTest =
    count($testIds);


$totalTrain =
    $totalDataset -
    $totalTest;

?>


<!-- =========================================
     TAB DATA LATIH
     ========================================= -->

<div
    id="dataLatih"
    class="dataset-tab-content active"
>

    <div class="dataset-info">

        <div class="dataset-info-text">

            <strong>
                Data Latih
            </strong>

            <span>
                <?= $totalTrain; ?> Data
            </span>

        </div>


        <button
            id="btnProsesKlasifikasi"
            class="btn btn-primary"
        >
            Latih Model
        </button>

    </div>


    <!-- =====================================
         TRAINING PANEL
         ===================================== -->

    <div
        id="trainingPanel"
        class="training-panel"
        style="display:none;"
    >

        <div class="training-header">

            <div>

                <h3>
                    Random Forest Training
                </h3>

                <span id="trainingStatus">
                    Menyiapkan proses training...
                </span>

            </div>


            <div class="training-spinner"></div>

        </div>


        <!-- PROGRESS -->

        <div class="training-progress-wrapper">

            <div class="training-progress-info">

                <span>
                    Progress Training
                </span>

                <strong id="trainingPercent">
                    0%
                </strong>

            </div>


            <div class="training-progress">

                <div
                    id="trainingProgressBar"
                    class="training-progress-bar"
                    style="width:0%;"
                ></div>

            </div>

        </div>


        <!-- TAHAPAN -->

        <div class="training-steps">


            <!-- STEP 1 -->

            <div
                class="training-step"
                id="stepDataset"
            >

                <div class="step-icon">
                    1
                </div>


                <div class="step-content">

                    <strong>
                        Menyiapkan Dataset
                    </strong>

                    <span>
                        Memuat 500 data penelitian
                    </span>

                </div>

            </div>


            <!-- STEP 2 -->

            <div
                class="training-step"
                id="stepSplit"
            >

                <div class="step-icon">
                    2
                </div>


                <div class="step-content">

                    <strong>
                        Pembagian Dataset
                    </strong>

                    <span>
                        400 data latih dan 100 data uji
                    </span>

                </div>

            </div>


            <!-- STEP 3 -->

            <div
                class="training-step"
                id="stepForest"
            >

                <div class="step-icon">
                    3
                </div>


                <div class="step-content">

                    <strong>
                        Membangun Random Forest
                    </strong>

                    <span>
                        100 Decision Tree sedang dibuat
                    </span>

                </div>

            </div>


            <!-- STEP 4 -->

            <div
                class="training-step"
                id="stepModel"
            >

                <div class="step-icon">
                    4
                </div>


                <div class="step-content">

                    <strong>
                        Menyimpan Model
                    </strong>

                    <span>
                        random_forest_model.pkl
                    </span>

                </div>

            </div>


            <!-- STEP 5 -->

            <div
                class="training-step"
                id="stepFinish"
            >

                <div class="step-icon">
                    5
                </div>


                <div class="step-content">

                    <strong>
                        Training Selesai
                    </strong>

                    <span>
                        Model Random Forest siap digunakan
                    </span>

                </div>

            </div>


            <!-- DETAIL TRAINING -->

            <div
                id="trainingDetailButton"
                class="training-detail-button"
                style="display:none;"
            >

                <a
                    href="index.php?page=training"
                    class="btn btn-primary"
                >
                    Lihat Detail Pelatihan Model
                </a>

            </div>

        </div>

    </div>


    <!-- =====================================
         TABEL DATA LATIH
         ===================================== -->

    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Nama Responden</th>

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
            |--------------------------------------------------------------------------
            | QUERY DATA LATIH
            |--------------------------------------------------------------------------
            */

            $queryLatih = false;


            if (!empty($safeTestIds)) {

                $queryLatih =
                    mysqli_query(
                        $conn,

                        "SELECT *
                         FROM tbl_kuesioner
                         WHERE label IS NOT NULL
                         AND label != ''
                         AND id NOT IN ($safeTestIds)
                         ORDER BY id ASC"
                    );

            }


            $noLatih = 1;


            if (
                $queryLatih &&
                mysqli_num_rows(
                    $queryLatih
                ) > 0
            ):

                while (
                    $row =
                    mysqli_fetch_assoc(
                        $queryLatih
                    )
                ):

            ?>

                <tr>

                    <td>
                        <?= $noLatih++; ?>
                    </td>


                    <td>
                        <?= htmlspecialchars(
                            $row['nama_driver']
                        ); ?>
                    </td>


                    <td>
                        <?= $row['kondisi_driver']; ?>
                    </td>


                    <td>
                        <?= $row['ketepatan_waktu']; ?>
                    </td>


                    <td>
                        <?= $row['sikap_driver']; ?>
                    </td>


                    <td>
                        <?= $row['kenyamanan_berkendara']; ?>
                    </td>


                    <td>
                        <?= $row['komunikasi']; ?>
                    </td>


                    <td>
                        <?= $row['harga']; ?>
                    </td>


                    <td>
                        <?= $row['keamanan_berkendara']; ?>
                    </td>


                    <td>
                        <?= $row['aturan_berkendara']; ?>
                    </td>


                    <td>
                        <?= $row['kondisi_kendaraan']; ?>
                    </td>


                    <td>
                        <?= htmlspecialchars(
                            $row['label']
                        ); ?>
                    </td>


                    <td>
                        <?= date(
                            'd/m/Y H:i',
                            strtotime(
                                $row['created_at']
                            )
                        ); ?>
                    </td>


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

                        <?php if ($totalDataset !== 500): ?>

                            Dataset harus berjumlah tepat
                            <strong>500</strong>
                            data.

                            <br>

                            Saat ini:
                            <strong>
                                <?= $totalDataset; ?>
                            </strong>
                            data.

                        <?php elseif (empty($testIds)): ?>

                            Pembagian dataset belum tersedia.

                        <?php else: ?>

                            Data latih belum tersedia.

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>



<!-- =========================================
     TAB DATA UJI
     ========================================= -->

<div
    id="dataUji"
    class="dataset-tab-content"
>

    <div class="dataset-info">

        <div class="dataset-info-text">

            <strong>
                Data Uji
            </strong>

            <span>
                <?= $totalTest; ?> Data
            </span>

        </div>
        <button
            id="btnEvaluasiModel"
            class="btn btn-primary"
            type="button"
        >
            Evaluasi Model
        </button>
        
    </div>
    <div id="evaluationPanel" class="evaluation-panel" style="display:none;">

    <div class="evaluation-loading">

        <div class="evaluation-spinner"></div>

        <div class="evaluation-loading-content">

            <strong id="evaluationStatus">
                Menyiapkan proses evaluasi...
            </strong>

            <div class="evaluation-progress-wrapper">

                <div
                    id="evaluationProgressBar"
                    class="evaluation-progress-bar"
                ></div>

            </div>

            <span id="evaluationPercent">
                0%
            </span>

        </div>

    </div>


    <div class="evaluation-steps">

        <div id="evaluationStep1">
            <span>1</span>
            Menyiapkan 100 data uji
        </div>

        <div id="evaluationStep2">
            <span>2</span>
            Menjalankan prediksi model
        </div>

        <div id="evaluationStep3">
            <span>3</span>
            Menghitung metrik evaluasi
        </div>

        <div id="evaluationStep4">
            <span>4</span>
            Menyimpan hasil evaluasi
        </div>

        <div id="evaluationStep5">
            <span>5</span>
            Evaluasi selesai
        </div>
        <div id="evaluationDetailButton"
            class="training-detail-button"
            style="display:none;">

            <a href="index.php?page=detail_evaluasi"
            class="btn btn-primary">
                Lihat Detail Pengujian Model
            </a>

        </div>

    </div>

</div>


    <!-- =====================================
         TABEL DATA UJI
         ===================================== -->

    <div class="table-responsive">

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Nama Responden</th>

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

                    <th>Prediksi</th>

                    <th>Tanggal</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

            <?php


            /*
            |--------------------------------------------------------------------------
            | QUERY DATA UJI
            |--------------------------------------------------------------------------
            */

            $queryTest = false;


            if (!empty($safeTestIds)) {

                $queryTest =
                    mysqli_query(
                        $conn,

                        "SELECT
                            k.*,
                            kl.hasil_klasifikasi

                         FROM tbl_kuesioner k

                         LEFT JOIN tbl_hasil_klasifikasi kl
                            ON kl.kuesioner_id = k.id

                         WHERE k.id IN ($safeTestIds)

                         AND k.label IS NOT NULL
                         AND k.label != ''

                         ORDER BY k.id ASC"
                    );

            }


            /*
            |--------------------------------------------------------------------------
            | NOMOR DATA UJI
            |--------------------------------------------------------------------------
            */

            $noTest = 1;


            /*
            |--------------------------------------------------------------------------
            | TAMPILKAN DATA
            |--------------------------------------------------------------------------
            */

            if (
                $queryTest &&
                mysqli_num_rows(
                    $queryTest
                ) > 0
            ):

                while (
                    $row =
                    mysqli_fetch_assoc(
                        $queryTest
                    )
                ):

            ?>

                <tr>

                    <!-- NO -->

                    <td>
                        <?= $noTest++; ?>
                    </td>


                    <!-- NAMA -->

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
                        <?= htmlspecialchars(
                            $row['label']
                        ); ?>
                    </td>


                    <!-- PREDIKSI -->

                    <td>

                        <?php

                        if (
                            !empty(
                                $row[
                                    'hasil_klasifikasi'
                                ]
                            )
                        ):

                        ?>

                            <?= htmlspecialchars(
                                $row[
                                    'hasil_klasifikasi'
                                ]
                            ); ?>

                        <?php else: ?>

                            -

                        <?php endif; ?>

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
                        colspan="15"
                        style="text-align:center;"
                    >

                        <?php if ($totalDataset !== 500): ?>

                            Dataset harus berjumlah tepat
                            <strong>500</strong>
                            data.

                            <br>

                            Saat ini:
                            <strong>
                                <?= $totalDataset; ?>
                            </strong>
                            data.

                        <?php elseif (empty($testIds)): ?>

                            Data uji belum tersedia.

                        <?php else: ?>

                            Data uji tidak ditemukan
                            berdasarkan ID testing.

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>



<!-- =========================================
     JAVASCRIPT TAB
     ========================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const tabs =
            document.querySelectorAll(
                ".dataset-tab"
            );


        const contents =
            document.querySelectorAll(
                ".dataset-tab-content"
            );


        if (
            !tabs.length ||
            !contents.length
        ) {

            return;

        }


        tabs.forEach(
            function (tab) {

                tab.addEventListener(
                    "click",
                    function () {

                        const targetId =
                            this.getAttribute(
                                "data-tab"
                            );


                        /*
                        Hapus active
                        */

                        tabs.forEach(
                            function (item) {

                                item.classList.remove(
                                    "active"
                                );

                            }
                        );


                        /*
                        Sembunyikan semua
                        */

                        contents.forEach(
                            function (content) {

                                content.classList.remove(
                                    "active"
                                );

                            }
                        );


                        /*
                        Aktifkan tab
                        */

                        this.classList.add(
                            "active"
                        );


                        /*
                        Tampilkan konten
                        */

                        const targetContent =
                            document.getElementById(
                                targetId
                            );


                        if (
                            targetContent
                        ) {

                            targetContent.classList.add(
                                "active"
                            );

                        }

                    }
                );

            }
        );

    }
);

document.addEventListener("DOMContentLoaded", function () {

    const btnEvaluasi =
        document.getElementById("btnEvaluasiModel");

    if (!btnEvaluasi) return;


    // ==========================================================
    // ELEMENT EVALUASI
    // ==========================================================

    const evaluationPanel =
        document.getElementById("evaluationPanel");

    const evaluationSpinner =
        document.querySelector(".evaluation-spinner");

    const evaluationProgressBar =
        document.getElementById("evaluationProgressBar");

    const evaluationPercent =
        document.getElementById("evaluationPercent");

    const evaluationStatus =
        document.getElementById("evaluationStatus");
    
    const evaluationDetailButton =
    document.getElementById("evaluationDetailButton");

    const evaluationSteps = [

        document.getElementById("evaluationStep1"),
        document.getElementById("evaluationStep2"),
        document.getElementById("evaluationStep3"),
        document.getElementById("evaluationStep4"),
        document.getElementById("evaluationStep5")

    ];


    // ==========================================================
    // VARIABLE
    // ==========================================================

    let evaluationInterval = null;


    // ==========================================================
    // SET STEP
    // ==========================================================

    function setEvaluationStep(
        index,
        progress,
        text
    ) {

        evaluationSteps.forEach(function (step, i) {

            if (!step) return;

            step.classList.remove("active");

            if (i < index) {

                step.classList.add("completed");

            } else {

                step.classList.remove("completed");

            }

        });


        if (evaluationSteps[index]) {

            evaluationSteps[index]
                .classList.add("active");

        }


        if (evaluationProgressBar) {

            evaluationProgressBar.style.width =
                progress + "%";

        }


        if (evaluationPercent) {

            evaluationPercent.innerText =
                progress + "%";

        }


        if (evaluationStatus) {

            evaluationStatus.innerText =
                text;

        }

    }


    // ==========================================================
    // RESET EVALUASI
    // ==========================================================

    function resetEvaluation() {

        if (evaluationInterval !== null) {

            clearInterval(
                evaluationInterval
            );

            evaluationInterval = null;

        }


        if (evaluationProgressBar) {

            evaluationProgressBar.style.width =
                "0%";

        }


        if (evaluationPercent) {

            evaluationPercent.innerText =
                "0%";

        }


        if (evaluationStatus) {

            evaluationStatus.innerText =
                "Menyiapkan proses evaluasi...";

        }


        evaluationSteps.forEach(function (step) {

            if (!step) return;

            step.classList.remove("active");
            step.classList.remove("completed");

        });


        if (evaluationSpinner) {

            evaluationSpinner.classList.remove(
                "stopped"
            );

        }

    }


    // ==========================================================
    // START LOADING
    // ==========================================================

    function startEvaluationLoading() {

        if (evaluationInterval !== null) {

            clearInterval(
                evaluationInterval
            );

        }


        let progress = 35;


        evaluationInterval =
            setInterval(function () {

                if (progress < 95) {

                    progress++;

                    if (evaluationProgressBar) {

                        evaluationProgressBar.style.width =
                            progress + "%";

                    }


                    if (evaluationPercent) {

                        evaluationPercent.innerText =
                            progress + "%";

                    }

                }

            }, 250);

    }


    // ==========================================================
    // STOP LOADING
    // ==========================================================

    function stopEvaluationLoading() {

        if (evaluationInterval !== null) {

            clearInterval(
                evaluationInterval
            );

            evaluationInterval = null;

        }


        if (evaluationSpinner) {

            evaluationSpinner.classList.add(
                "stopped"
            );

        }

    }


    // ==========================================================
    // EVALUASI BERHASIL
    // ==========================================================

    function evaluationSuccess() {

        /*
        ----------------------------------------------------------
        Hentikan loading
        ----------------------------------------------------------
        */

        stopEvaluationLoading();


        /*
        ----------------------------------------------------------
        100%
        ----------------------------------------------------------
        */

        setEvaluationStep(
            4,
            100,
            "Evaluasi Random Forest berhasil!"
        );


        /*
        ----------------------------------------------------------
        Semua step selesai
        ----------------------------------------------------------
        */

        evaluationSteps.forEach(function (step) {

            if (!step) return;

            step.classList.remove("active");

            step.classList.add("completed");

        });


        /*
        ----------------------------------------------------------
        Pastikan spinner berhenti
        ----------------------------------------------------------
        */

        if (evaluationSpinner) {

            evaluationSpinner.classList.add(
                "stopped"
            );

        }
        if (evaluationDetailButton) {
            evaluationDetailButton.style.display = "block";
        }


        /*
        ----------------------------------------------------------
        Aktifkan tombol
        ----------------------------------------------------------
        */

        btnEvaluasi.disabled = false;

        btnEvaluasi.innerText =
            "Test Model";

    }


    // ==========================================================
    // EVALUASI GAGAL
    // ==========================================================

    function evaluationFailed(message) {

        stopEvaluationLoading();


        if (evaluationProgressBar) {

            evaluationProgressBar.style.width =
                "0%";

        }


        if (evaluationPercent) {

            evaluationPercent.innerText =
                "0%";

        }


        if (evaluationStatus) {

            evaluationStatus.innerText =
                message ||
                "Evaluasi Random Forest gagal.";

        }


        if (evaluationSteps[2]) {

            evaluationSteps[2]
                .classList.remove("active");

        }


        btnEvaluasi.disabled = false;

        btnEvaluasi.innerText =
            "Test Model";

    }


    // ==========================================================
    // BUTTON TEST MODEL
    // ==========================================================

    btnEvaluasi.addEventListener(
        "click",
        function () {

            const konfirmasi =
                confirm(
                    "Jalankan pengujian model Random Forest menggunakan 100 data uji?"
                );


            if (!konfirmasi) {

                return;

            }


            /*
            ------------------------------------------------------
            Tampilkan panel
            ------------------------------------------------------
            */

            if (evaluationPanel) {

                evaluationPanel.style.display =
                    "block";

            }


            /*
            ------------------------------------------------------
            Reset
            ------------------------------------------------------
            */

            resetEvaluation();


            /*
            ------------------------------------------------------
            Disable tombol
            ------------------------------------------------------
            */

            btnEvaluasi.disabled = true;

            btnEvaluasi.innerText =
                "Sedang Menguji...";


            /*
            ------------------------------------------------------
            STEP 1
            ------------------------------------------------------
            */

            setEvaluationStep(
                0,
                10,
                "Menyiapkan 100 data uji..."
            );


            /*
            ------------------------------------------------------
            STEP 2
            ------------------------------------------------------
            */

            setTimeout(function () {

                setEvaluationStep(
                    1,
                    30,
                    "Menjalankan prediksi model Random Forest..."
                );

            }, 500);


            /*
            ------------------------------------------------------
            STEP 3
            ------------------------------------------------------
            */

            setTimeout(function () {

                setEvaluationStep(
                    2,
                    35,
                    "Menghitung Accuracy, Precision, Recall, dan F1-Score..."
                );


                /*
                --------------------------------------------------
                Mulai animasi
                --------------------------------------------------
                */

                startEvaluationLoading();


                /*
                --------------------------------------------------
                Jalankan Python
                --------------------------------------------------
                */

                fetch(
                    "ajax/evaluate_model.php",
                    {
                        method: "POST",

                        headers: {
                            "X-Requested-With":
                                "XMLHttpRequest"
                        }
                    }
                )


                /*
                --------------------------------------------------
                RESPONSE
                --------------------------------------------------
                */

                .then(function (response) {

                    if (!response.ok) {

                        throw new Error(
                            "HTTP Error " +
                            response.status
                        );

                    }


                    return response.json();

                })


                /*
                --------------------------------------------------
                HASIL
                --------------------------------------------------
                */

                .then(function (data) {

                    console.log(
                        "Evaluation response:",
                        data
                    );


                    if (data.status === true) {

                        /*
                        ------------------------------
                        Step penyimpanan
                        ------------------------------
                        */

                        setEvaluationStep(
                            3,
                            90,
                            "Menyimpan hasil evaluasi model..."
                        );


                        setTimeout(function () {

                            evaluationSuccess();

                        }, 500);

                    }

                    else {

                        console.error(
                            "Output Python:",
                            data.output
                        );


                        evaluationFailed(

                            data.message ||
                            "Pengujian model gagal."

                        );

                    }

                })


                /*
                --------------------------------------------------
                ERROR
                --------------------------------------------------
                */

                .catch(function (error) {

                    console.error(
                        "Evaluation error:",
                        error
                    );


                    evaluationFailed(
                        "Terjadi kesalahan saat menjalankan evaluasi model."
                    );

                });

            }, 1000);

        }

    );

});

document.addEventListener("DOMContentLoaded", function () {

    const btnDeleteAll =
        document.getElementById("btnDeleteAllDataset");

    if (!btnDeleteAll) {
        return;
    }

    btnDeleteAll.addEventListener("click", function () {

        const konfirmasi = confirm(
            "Apakah Anda yakin ingin menghapus SEMUA dataset?\n\n" +
            "Data kuesioner, hasil klasifikasi, dan hasil evaluasi model akan dihapus."
        );

        if (!konfirmasi) {
            return;
        }

        btnDeleteAll.disabled = true;
        btnDeleteAll.innerText = "Menghapus...";

        fetch("ajax/dataset.php?action=delete_all", {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })

        .then(function (response) {

            if (!response.ok) {

                throw new Error(
                    "HTTP Error " + response.status
                );

            }

            return response.json();

        })

        .then(function (data) {

            console.log(
                "Delete all response:",
                data
            );

            if (data.status === true) {

                alert(
                    "Semua dataset berhasil dihapus."
                );

                /*
                 * Refresh halaman agar:
                 * - Data Latih = 0
                 * - Data Uji = 0
                 * - Dataset kosong
                 * - Hasil evaluasi ikut terhapus
                 */
                window.location.reload();

            } else {

                console.error(
                    "Delete all error:",
                    data
                );

                alert(
                    data.message ||
                    "Gagal menghapus semua dataset."
                );

                btnDeleteAll.disabled = false;
                btnDeleteAll.innerText =
                    "Hapus Semua";

            }

        })

        .catch(function (error) {

            console.error(
                "Delete all error:",
                error
            );

            alert(
                "Terjadi kesalahan saat menghapus dataset."
            );

            btnDeleteAll.disabled = false;
            btnDeleteAll.innerText =
                "Hapus Semua";

        });

    });

});

</script>