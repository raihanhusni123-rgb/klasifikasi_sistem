<?php
/*
|--------------------------------------------------------------------------
| DETAIL EVALUASI MODEL RANDOM FOREST
|--------------------------------------------------------------------------
*/
?>
<style>

/* =========================================================
   DETAIL EVALUASI
   ========================================================= */

.detail-evaluasi-page {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 30px;
    box-sizing: border-box;
}


/* =========================================================
   HEADER
   ========================================================= */

.detail-evaluasi-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;

    margin-bottom: 25px;
    padding: 24px 28px;

    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;

    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.detail-evaluasi-page .page-header h2 {
    margin: 0 0 6px 0;

    font-size: 26px;
    font-weight: 700;

    color: #1e293b;
}

.detail-evaluasi-page .page-header p {
    margin: 0;

    font-size: 14px;
    color: #64748b;
}


/* =========================================================
   BUTTON
   ========================================================= */

.detail-evaluasi-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 10px 16px;

    border-radius: 8px;
    border: none;

    font-size: 14px;
    font-weight: 600;

    text-decoration: none;
    cursor: pointer;

    transition: all 0.2s ease;
}

.detail-evaluasi-page .btn-primary {
    background: #2563eb;
    color: #ffffff;
}

.detail-evaluasi-page .btn-primary:hover {
    background: #1d4ed8;
}

.detail-evaluasi-page .btn-secondary {
    background: #64748b;
    color: #ffffff;
}

.detail-evaluasi-page .btn-secondary:hover {
    background: #475569;
}


/* =========================================================
   LOADING
   ========================================================= */

.evaluation-detail-loading {
    min-height: 180px;

    display: flex;
    flex-direction: column;

    align-items: center;
    justify-content: center;

    gap: 15px;

    background: #ffffff;

    border: 1px solid #e5e7eb;
    border-radius: 12px;

    color: #64748b;
}

.evaluation-detail-loading p {
    margin: 0;
    font-size: 14px;
}


/* =========================================================
   SPINNER
   ========================================================= */

.evaluation-detail-spinner {
    width: 38px;
    height: 38px;

    border: 4px solid #e5e7eb;
    border-top-color: #2563eb;

    border-radius: 50%;

    animation: evaluationSpin 0.8s linear infinite;
}

@keyframes evaluationSpin {
    to {
        transform: rotate(360deg);
    }
}


/* =========================================================
   ERROR
   ========================================================= */

.evaluation-detail-error {
    padding: 22px;

    margin-bottom: 25px;

    background: #fef2f2;

    border: 1px solid #fecaca;
    border-radius: 10px;

    color: #991b1b;
}

.evaluation-detail-error strong {
    display: block;

    margin-bottom: 7px;

    font-size: 16px;
}

.evaluation-detail-error p {
    margin: 0 0 15px 0;

    font-size: 14px;
}


/* =========================================================
   SECTION
   ========================================================= */

.detail-section {
    margin-bottom: 25px;

    padding: 25px;

    background: #ffffff;

    border: 1px solid #e5e7eb;
    border-radius: 12px;

    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.detail-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 20px;

    padding-bottom: 15px;

    border-bottom: 1px solid #e5e7eb;
}

.detail-section-header h3 {
    margin: 0 0 5px 0;

    font-size: 20px;
    font-weight: 700;

    color: #1e293b;
}

.detail-section-header span {
    font-size: 13px;
    color: #64748b;
}


/* =========================================================
   INFORMASI MODEL
   ========================================================= */

.evaluation-info-grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;
}

.evaluation-info-card {
    padding: 18px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.evaluation-info-card span {
    display: block;

    margin-bottom: 8px;

    font-size: 13px;

    color: #64748b;
}

.evaluation-info-card strong {
    display: block;

    font-size: 18px;

    color: #1e293b;
}


/* =========================================================
   FEATURE LIST
   ========================================================= */

.feature-list-wrapper {
    margin-top: 25px;
}

.feature-list-wrapper h4 {
    margin: 0 0 12px 0;

    font-size: 15px;
    color: #334155;
}

.feature-list {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 10px;
}

.feature-item {
    display: block;

    padding: 11px 14px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 8px;

    font-size: 13px;
    color: #334155;
}


/* =========================================================
   RINGKASAN PENGUJIAN
   ========================================================= */

.evaluation-summary-grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;
}

.evaluation-summary-card {
    padding: 20px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 10px;

    text-align: center;
}

.evaluation-summary-card span {
    display: block;

    margin-bottom: 8px;

    font-size: 13px;

    color: #64748b;
}

.evaluation-summary-card strong {
    display: block;

    font-size: 28px;
    font-weight: 700;

    color: #1e293b;
}

.evaluation-summary-card small {
    display: block;

    margin-top: 4px;

    font-size: 12px;
    color: #94a3b8;
}


/* =========================================================
   METRICS
   ========================================================= */

.metrics-grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;
}

.metric-card {
    padding: 22px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 10px;

    text-align: center;
}

.metric-card span {
    display: block;

    margin-bottom: 8px;

    font-size: 14px;
    font-weight: 600;

    color: #64748b;
}

.metric-card strong {
    display: block;

    margin-bottom: 6px;

    font-size: 28px;
    font-weight: 700;

    color: #2563eb;
}

.metric-card small {
    display: block;

    font-size: 12px;

    color: #94a3b8;
}


/* =========================================================
   TABLE RESPONSIVE
   ========================================================= */

.detail-evaluasi-page .table-responsive {
    width: 100%;

    overflow-x: auto;

    border: 1px solid #e5e7eb;
    border-radius: 10px;
}


/* =========================================================
   TABLE
   ========================================================= */

.detail-evaluasi-page table {
    width: 100%;

    border-collapse: collapse;

    background: #ffffff;

    font-size: 13px;
}

.detail-evaluasi-page table th {
    padding: 13px 14px;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    color: #334155;

    font-weight: 700;

    text-align: left;

    white-space: nowrap;
}

.detail-evaluasi-page table td {
    padding: 12px 14px;

    border-bottom: 1px solid #e5e7eb;

    color: #475569;

    white-space: nowrap;
}

.detail-evaluasi-page table tbody tr:hover {
    background: #f8fafc;
}

.detail-evaluasi-page table tbody tr:last-child td {
    border-bottom: none;
}


/* =========================================================
   CONFUSION MATRIX
   ========================================================= */

.confusion-matrix-container {
    width: 100%;

    overflow-x: auto;
}

.confusion-matrix {
    width: 100%;

    min-width: 650px;

    border-collapse: collapse;

    text-align: center;
}

.confusion-matrix th {
    padding: 15px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    font-weight: 700;

    color: #334155;
}

.confusion-matrix td {
    padding: 18px;

    border: 1px solid #e2e8f0;

    font-size: 18px;

    font-weight: 700;

    color: #1e293b;
}

.confusion-matrix tbody td {
    background: #ffffff;
}

.confusion-matrix tbody tr:hover td {
    background: #f8fafc;
}


/* =========================================================
   STATUS BENAR / SALAH
   ========================================================= */

.evaluation-status-success,
.evaluation-status-failed {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: 12px;
    font-weight: 700;
}

.evaluation-status-success {
    background: #dcfce7;
    color: #166534;
}

.evaluation-status-failed {
    background: #fee2e2;
    color: #991b1b;
}


/* =========================================================
   TERMINAL
   ========================================================= */

.evaluation-terminal {
    width: 100%;

    min-height: 250px;

    max-height: 600px;

    overflow: auto;

    padding: 20px;

    box-sizing: border-box;

    background: #0f172a;

    border-radius: 10px;

    color: #e2e8f0;

    font-family:
        Consolas,
        "Courier New",
        monospace;

    font-size: 12px;

    line-height: 1.6;

    white-space: pre-wrap;
}


/* =========================================================
   RESPONSIVE TABLET
   ========================================================= */

@media (max-width: 1000px) {

    .evaluation-info-grid,
    .evaluation-summary-grid,
    .metrics-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .feature-list {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

}


/* =========================================================
   RESPONSIVE MOBILE
   ========================================================= */

@media (max-width: 700px) {

    .detail-evaluasi-page {
        padding: 15px;
    }


    .detail-evaluasi-page .page-header {
        flex-direction: column;

        align-items: flex-start;

        padding: 20px;
    }


    .evaluation-info-grid,
    .evaluation-summary-grid,
    .metrics-grid,
    .feature-list {
        grid-template-columns: 1fr;
    }


    .detail-section {
        padding: 18px;
    }


    .detail-section-header {
        align-items: flex-start;
    }


    .detail-evaluasi-page .page-header h2 {
        font-size: 22px;
    }


    .metric-card strong {
        font-size: 24px;
    }


    .evaluation-summary-card strong {
        font-size: 24px;
    }

}

</style>    
<div class="detail-evaluasi-page">

    <!-- =========================================================
         HEADER
         ========================================================= -->

    <div class="page-header">

        <div>
            <h2>Detail Pengujian Model</h2>

            <p>
                Detail hasil pengujian model Random Forest
                menggunakan data uji.
            </p>
        </div>

        <a
            href="index.php?page=dataset_testing"
            class="btn btn-secondary"
        >
            ← Kembali ke Dataset
        </a>

    </div>


    <!-- =========================================================
         LOADING
         ========================================================= -->

    <div
        id="evaluationLoading"
        class="evaluation-detail-loading"
    >

        <div class="evaluation-detail-spinner"></div>

        <p>
            Memuat detail hasil pengujian model...
        </p>

    </div>


    <!-- =========================================================
         ERROR
         ========================================================= -->

    <div
        id="evaluationError"
        class="evaluation-detail-error"
        style="display:none;"
    >

        <strong>
            Gagal memuat detail evaluasi
        </strong>

        <p id="evaluationErrorMessage"></p>

        <button
            type="button"
            class="btn btn-primary"
            onclick="loadEvaluationDetail()"
        >
            Coba Lagi
        </button>

    </div>


    <!-- =========================================================
         CONTENT
         ========================================================= -->

    <div
        id="evaluationContent"
        style="display:none;"
    >


        <!-- =====================================================
             INFORMASI MODEL
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Informasi Model
                    </h3>

                    <span>
                        Konfigurasi model Random Forest
                    </span>

                </div>

            </div>


            <div class="evaluation-info-grid">

                <div class="evaluation-info-card">

                    <span>
                        Algoritma
                    </span>

                    <strong>
                        Random Forest
                    </strong>

                </div>


                <div class="evaluation-info-card">

                    <span>
                        Jumlah Decision Tree
                    </span>

                    <strong id="modelTrees">
                        -
                    </strong>

                </div>


                <div class="evaluation-info-card">

                    <span>
                        Jumlah Fitur
                    </span>

                    <strong id="modelFeatures">
                        -
                    </strong>

                </div>


                <div class="evaluation-info-card">

                    <span>
                        Jumlah Kelas
                    </span>

                    <strong id="modelClasses">
                        -
                    </strong>

                </div>

            </div>


            <!-- FITUR -->

            <div class="feature-list-wrapper">

                <h4>
                    Variabel yang Digunakan
                </h4>

                <div
                    id="featureList"
                    class="feature-list"
                ></div>

            </div>

        </div>


        <!-- =====================================================
             RINGKASAN DATA
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Ringkasan Pengujian
                    </h3>

                    <span>
                        Pembagian data penelitian
                    </span>

                </div>

            </div>


            <div class="evaluation-summary-grid">

                <div class="evaluation-summary-card">

                    <span>
                        Data Latih
                    </span>

                    <strong id="trainData">
                        -
                    </strong>

                    <small>
                        Data
                    </small>

                </div>


                <div class="evaluation-summary-card">

                    <span>
                        Data Uji
                    </span>

                    <strong id="testData">
                        -
                    </strong>

                    <small>
                        Data
                    </small>

                </div>


                <div class="evaluation-summary-card">

                    <span>
                        Prediksi Benar
                    </span>

                    <strong id="correctData">
                        -
                    </strong>

                    <small>
                        Data
                    </small>

                </div>


                <div class="evaluation-summary-card">

                    <span>
                        Prediksi Salah
                    </span>

                    <strong id="wrongData">
                        -
                    </strong>

                    <small>
                        Data
                    </small>

                </div>

            </div>

        </div>


        <!-- =====================================================
             METRIK EVALUASI
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Metrik Evaluasi
                    </h3>

                    <span>
                        Hasil pengukuran performa model
                    </span>

                </div>

            </div>


            <div class="metrics-grid">

                <div class="metric-card">

                    <span>
                        Accuracy
                    </span>

                    <strong id="metricAccuracy">
                        -
                    </strong>

                    <small>
                        Tingkat ketepatan prediksi
                    </small>

                </div>


                <div class="metric-card">

                    <span>
                        Precision
                    </span>

                    <strong id="metricPrecision">
                        -
                    </strong>

                    <small>
                        Ketepatan prediksi positif
                    </small>

                </div>


                <div class="metric-card">

                    <span>
                        Recall
                    </span>

                    <strong id="metricRecall">
                        -
                    </strong>

                    <small>
                        Kemampuan mengenali kelas
                    </small>

                </div>


                <div class="metric-card">

                    <span>
                        F1-Score
                    </span>

                    <strong id="metricF1">
                        -
                    </strong>

                    <small>
                        Keseimbangan Precision dan Recall
                    </small>

                </div>

            </div>

        </div>


        <!-- =====================================================
             CONFUSION MATRIX
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Confusion Matrix
                    </h3>

                    <span>
                        Perbandingan label sebenarnya dengan hasil prediksi
                    </span>

                </div>

            </div>


            <div
                id="confusionMatrixContainer"
                class="confusion-matrix-container"
            >

                <p>
                    Data confusion matrix akan ditampilkan
                    berdasarkan hasil pengujian.
                </p>

            </div>

        </div>


        <!-- =====================================================
             CLASSIFICATION REPORT
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Classification Report
                    </h3>

                    <span>
                        Performa model pada setiap kelas
                    </span>

                </div>

            </div>


            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>Kelas</th>

                            <th>Precision</th>

                            <th>Recall</th>

                            <th>F1-Score</th>

                            <th>Support</th>

                        </tr>

                    </thead>


                    <tbody
                        id="classificationReportBody"
                    >

                        <tr>

                            <td
                                colspan="5"
                                style="text-align:center;"
                            >
                                Memuat data...
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             DETAIL DATA PENGUJIAN
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Detail Data Pengujian
                    </h3>

                    <span>
                        Hasil prediksi seluruh data uji
                    </span>

                </div>

            </div>


            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>ID</th>

                            <th>Nama Responden</th>

                            <th>Ground Truth</th>

                            <th>Prediksi</th>

                            <th>Confidence</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody
                        id="testingResultsBody"
                    >

                        <tr>

                            <td
                                colspan="7"
                                style="text-align:center;"
                            >
                                Memuat data...
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             TERMINAL OUTPUT
             ===================================================== -->

        <div class="detail-section">

            <div class="detail-section-header">

                <div>

                    <h3>
                        Output Pengujian
                    </h3>

                    <span>
                        Informasi proses evaluasi model
                    </span>

                </div>

            </div>


            <pre
                id="terminalOutput"
                class="evaluation-terminal"
            >Memuat output pengujian...</pre>

        </div>


    </div>

</div>



<!-- =========================================================
     JAVASCRIPT
     ========================================================= -->

<script>

function loadEvaluationDetail() {

    const loading =
        document.getElementById(
            "evaluationLoading"
        );

    const content =
        document.getElementById(
            "evaluationContent"
        );

    const error =
        document.getElementById(
            "evaluationError"
        );

    const errorMessage =
        document.getElementById(
            "evaluationErrorMessage"
        );


    /*
    ---------------------------------------------------------
    RESET
    ---------------------------------------------------------
    */

    if (loading) {

        loading.style.display =
            "flex";

    }

    if (content) {

        content.style.display =
            "none";

    }

    if (error) {

        error.style.display =
            "none";

    }


    /*
    ---------------------------------------------------------
    REQUEST
    ---------------------------------------------------------
    */

    fetch(
        "ajax/detail_evaluasi.php",
        {
            method: "GET",

            headers: {
                "X-Requested-With":
                    "XMLHttpRequest"
            }
        }
    )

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
    ---------------------------------------------------------
    HASIL
    ---------------------------------------------------------
    */

    .then(function (data) {

        console.log(
            "Detail evaluation:",
            data
        );


        if (
            !data.status
        ) {

            throw new Error(
                data.message ||
                "Data evaluasi tidak tersedia."
            );

        }


        /*
        -----------------------------------------------------
        TAMPILKAN DATA
        -----------------------------------------------------
        */

        renderModelInformation(data.model);

        renderEvaluation(
            data.evaluation,
            data.testing_results
        );

        renderTerminalOutput(
            data.terminal_output
        );

        renderTestingResults(
            data.testing_results
        );

        renderClassificationReport(
            data.testing_results
        );

        renderConfusionMatrix(
            data.testing_results
        );


        /*
        -----------------------------------------------------
        SELESAI
        -----------------------------------------------------
        */

        if (loading) {

            loading.style.display =
                "none";

        }

        if (content) {

            content.style.display =
                "block";

        }

    })


    /*
    ---------------------------------------------------------
    ERROR
    ---------------------------------------------------------
    */

    .catch(function (err) {

        console.error(
            "Detail evaluation error:",
            err
        );


        if (loading) {

            loading.style.display =
                "none";

        }


        if (error) {

            error.style.display =
                "block";

        }


        if (errorMessage) {

            errorMessage.innerText =
                err.message ||
                "Terjadi kesalahan.";
        }

    });

}



/* =========================================================
   INFORMASI MODEL
   ========================================================= */

function renderModelInformation(model) {

    if (!model) {
        return;
    }


    const trees =
        document.getElementById(
            "modelTrees"
        );

    const features =
        document.getElementById(
            "modelFeatures"
        );

    const classes =
        document.getElementById(
            "modelClasses"
        );

    const featureList =
        document.getElementById(
            "featureList"
        );


    if (trees) {

        trees.innerText =
            model.n_estimators || "-";

    }


    if (features) {

        features.innerText =
            model.n_features || "-";

    }


    if (classes) {

        classes.innerText =
            model.classes
                ? model.classes.length
                : "-";

    }


    if (
        featureList &&
        Array.isArray(model.features)
    ) {

        featureList.innerHTML = "";


        model.features.forEach(
            function (feature, index) {

                const item =
                    document.createElement(
                        "span"
                    );

                item.className =
                    "feature-item";

                item.innerText =
                    (index + 1) +
                    ". " +
                    formatFeatureName(
                        feature
                    );

                featureList.appendChild(
                    item
                );

            }
        );

    }

}



/* =========================================================
   EVALUATION
   ========================================================= */

function renderEvaluation(
    evaluation,
    testingResults
) {

    if (!evaluation) {
        return;
    }


    /*
    ---------------------------------------------------------
    DATA LATIH
    ---------------------------------------------------------
    */

    const trainData =
        document.getElementById(
            "trainData"
        );

    const testData =
        document.getElementById(
            "testData"
        );


    if (trainData) {

        trainData.innerText =
            evaluation.train_data;

    }


    if (testData) {

        testData.innerText =
            evaluation.test_data;

    }


    /*
    ---------------------------------------------------------
    BENAR / SALAH
    ---------------------------------------------------------
    */

    let correct = 0;
    let wrong = 0;


    if (
        Array.isArray(testingResults)
    ) {

        testingResults.forEach(
            function (row) {

                if (
                    row.ground_truth ===
                    row.prediksi
                ) {

                    correct++;

                } else {

                    wrong++;

                }

            }
        );

    }


    document.getElementById(
        "correctData"
    ).innerText = correct;


    document.getElementById(
        "wrongData"
    ).innerText = wrong;


    /*
    ---------------------------------------------------------
    METRIK
    ---------------------------------------------------------
    */

    document.getElementById(
        "metricAccuracy"
    ).innerText =
        formatPercentage(
            evaluation.accuracy
        );


    document.getElementById(
        "metricPrecision"
    ).innerText =
        formatPercentage(
            evaluation.precision
        );


    document.getElementById(
        "metricRecall"
    ).innerText =
        formatPercentage(
            evaluation.recall
        );


    document.getElementById(
        "metricF1"
    ).innerText =
        formatPercentage(
            evaluation.f1_score
        );

}



/* =========================================================
   DETAIL DATA TESTING
   ========================================================= */

function renderTestingResults(
    results
) {

    const tbody =
        document.getElementById(
            "testingResultsBody"
        );


    if (!tbody) {
        return;
    }


    tbody.innerHTML = "";


    if (
        !Array.isArray(results) ||
        results.length === 0
    ) {

        tbody.innerHTML = `

            <tr>

                <td
                    colspan="7"
                    style="text-align:center;"
                >
                    Tidak ada data pengujian.
                </td>

            </tr>

        `;

        return;

    }


    results.forEach(
        function (row, index) {

            const benar =
                row.ground_truth ===
                row.prediksi;


            const tr =
                document.createElement(
                    "tr"
                );


            tr.innerHTML = `

                <td>
                    ${index + 1}
                </td>

                <td>
                    ${escapeHtml(row.id)}
                </td>

                <td>
                    ${escapeHtml(row.nama_driver)}
                </td>

                <td>
                    ${escapeHtml(row.ground_truth)}
                </td>

                <td>
                    ${escapeHtml(row.prediksi)}
                </td>

                <td>
                    ${formatConfidence(
                        row.confidence
                    )}
                </td>

                <td>

                    <span class="${
                        benar
                            ? "evaluation-status-success"
                            : "evaluation-status-failed"
                    }">

                        ${
                            benar
                                ? "Benar"
                                : "Salah"
                        }

                    </span>

                </td>

            `;


            tbody.appendChild(
                tr
            );

        }
    );

}



/* =========================================================
   CLASSIFICATION REPORT
   ========================================================= */

function renderClassificationReport(
    results
) {

    const tbody =
        document.getElementById(
            "classificationReportBody"
        );


    if (!tbody) {
        return;
    }


    tbody.innerHTML = "";


    if (
        !Array.isArray(results) ||
        results.length === 0
    ) {

        tbody.innerHTML = `

            <tr>

                <td
                    colspan="5"
                    style="text-align:center;"
                >
                    Tidak ada data.
                </td>

            </tr>

        `;

        return;

    }


    const labels = [
        "Baik",
        "Cukup Baik",
        "Kurang Baik"
    ];


    labels.forEach(
        function (label) {

            const actual =
                results.filter(
                    function (row) {

                        return row.ground_truth ===
                            label;

                    }
                );


            const predicted =
                results.filter(
                    function (row) {

                        return row.prediksi ===
                            label;

                    }
                );


            const truePositive =
                results.filter(
                    function (row) {

                        return (
                            row.ground_truth === label &&
                            row.prediksi === label
                        );

                    }
                ).length;


            const precision =
                predicted.length > 0
                    ? truePositive /
                      predicted.length
                    : 0;


            const recall =
                actual.length > 0
                    ? truePositive /
                      actual.length
                    : 0;


            const f1 =
                (
                    precision +
                    recall
                ) > 0
                    ? (
                        2 *
                        precision *
                        recall
                    ) /
                    (
                        precision +
                        recall
                    )
                    : 0;


            const tr =
                document.createElement(
                    "tr"
                );


            tr.innerHTML = `

                <td>
                    ${escapeHtml(label)}
                </td>

                <td>
                    ${formatPercentage(
                        precision
                    )}
                </td>

                <td>
                    ${formatPercentage(
                        recall
                    )}
                </td>

                <td>
                    ${formatPercentage(
                        f1
                    )}
                </td>

                <td>
                    ${actual.length}
                </td>

            `;


            tbody.appendChild(
                tr
            );

        }
    );

}



/* =========================================================
   CONFUSION MATRIX
   ========================================================= */

function renderConfusionMatrix(
    results
) {

    const container =
        document.getElementById(
            "confusionMatrixContainer"
        );


    if (!container) {
        return;
    }


    const labels = [
        "Baik",
        "Cukup Baik",
        "Kurang Baik"
    ];


    const matrix = {};


    labels.forEach(
        function (actual) {

            matrix[actual] = {};

            labels.forEach(
                function (predicted) {

                    matrix[actual][predicted] =
                        0;

                }
            );

        }
    );


    if (
        Array.isArray(results)
    ) {

        results.forEach(
            function (row) {

                if (
                    matrix[row.ground_truth] &&
                    matrix[row.ground_truth][row.prediksi]
                    !== undefined
                ) {

                    matrix[
                        row.ground_truth
                    ][
                        row.prediksi
                    ]++;

                }

            }
        );

    }


    let html = `

        <table class="confusion-matrix">

            <thead>

                <tr>

                    <th>
                        Actual \\ Predicted
                    </th>

    `;


    labels.forEach(
        function (label) {

            html += `
                <th>
                    ${escapeHtml(label)}
                </th>
            `;

        }
    );


    html += `

                </tr>

            </thead>

            <tbody>

    `;


    labels.forEach(
        function (actual) {

            html += `

                <tr>

                    <th>
                        ${escapeHtml(actual)}
                    </th>

            `;


            labels.forEach(
                function (predicted) {

                    html += `

                        <td>
                            ${
                                matrix[
                                    actual
                                ][
                                    predicted
                                ]
                            }
                        </td>

                    `;

                }
            );


            html += `

                </tr>

            `;

        }
    );


    html += `

            </tbody>

        </table>

    `;


    container.innerHTML =
        html;

}



/* =========================================================
   FORMAT PERSENTASE
   ========================================================= */

function formatPercentage(value) {

    let number =
        parseFloat(value);


    if (
        isNaN(number)
    ) {

        return "-";

    }


    /*
    evaluate_model.py menyimpan
    nilai metrik dalam bentuk persen.
    */

    return number.toFixed(2) + "%";

}



/* =========================================================
   FORMAT CONFIDENCE
   ========================================================= */

function formatConfidence(value) {

    let number =
        parseFloat(value);


    if (
        isNaN(number)
    ) {

        return "-";

    }


    /*
    Confidence dari predict_proba
    berbentuk 0 - 1.
    */

    return (
        number * 1
    ).toFixed(2) + "%";

}



/* =========================================================
   NAMA FITUR
   ========================================================= */

function formatFeatureName(
    feature
) {

    const names = {

        "kondisi_driver":
            "Kondisi Driver",

        "ketepatan_waktu":
            "Ketepatan Waktu",

        "sikap_driver":
            "Sikap Driver",

        "kenyamanan_berkendara":
            "Kenyamanan Berkendara",

        "komunikasi":
            "Komunikasi",

        "harga":
            "Harga",

        "keamanan_berkendara":
            "Keamanan Berkendara",

        "aturan_berkendara":
            "Aturan Berkendara",

        "kondisi_kendaraan":
            "Kondisi Kendaraan"

    };


    return names[feature] ||
        feature;

}



/* =========================================================
   ESCAPE HTML
   ========================================================= */

function escapeHtml(value) {

    if (
        value === null ||
        value === undefined
    ) {

        return "";

    }


    return String(value)
        .replace(
            /&/g,
            "&amp;"
        )
        .replace(
            /</g,
            "&lt;"
        )
        .replace(
            />/g,
            "&gt;"
        )
        .replace(
            /"/g,
            "&quot;"
        )
        .replace(
            /'/g,
            "&#039;"
        );

}

/* =========================================================
   TERMINAL OUTPUT
   ========================================================= */

function renderTerminalOutput(
    output
) {

    const terminal =
        document.getElementById(
            "terminalOutput"
        );


    if (!terminal) {

        console.error(
            "Elemen terminal Output tidak ditemukan."
        );

        return;

    }


    if (
        typeof output === "string" &&
        output.trim() !== ""
    ) {

        terminal.textContent =
            output;

    } else {

        terminal.textContent =
            "Terminal output belum tersedia.";

    }

}

/* =========================================================
   LOAD SAAT HALAMAN DIBUKA
   ========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        loadEvaluationDetail();

    }
);

</script>