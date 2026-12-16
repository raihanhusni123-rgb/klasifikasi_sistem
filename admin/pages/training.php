<?php

$logFile = __DIR__ . '/../training_log.txt';

$trainingLog = file_exists($logFile)
    ? file_get_contents($logFile)
    : "Belum ada proses training yang dijalankan.";

?>

<style>

.training-detail-page {
    padding: 25px;
}

.training-header {
    margin-bottom: 25px;
}

.training-header h2 {
    margin: 0;
    font-size: 26px;
    color: #1f2937;
}

.training-header p {
    margin-top: 6px;
    color: #6b7280;
}


/* MODEL INFO */

.model-info-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.model-info-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
}

.model-info-card span {
    display: block;
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 8px;
}

.model-info-card strong {
    font-size: 25px;
    color: #111827;
}


/* SECTION */

.training-section {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 25px;
}

.training-section h3 {
    margin: 0;
    color: #1f2937;
}

.training-section-description {
    margin-top: 5px;
    margin-bottom: 18px;
    color: #6b7280;
    font-size: 13px;
}


/* FEATURE */

.feature-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    background: #f9fafb;
}

.feature-number {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;

    background: #2563eb;
    color: #ffffff;

    border-radius: 7px;
    font-size: 12px;
    font-weight: bold;
}

.feature-name {
    font-weight: 600;
    color: #374151;
}

.feature-code {
    margin-left: auto;
    font-size: 11px;
    color: #9ca3af;
}


/* TREE */

.tree-selector {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #ffffff;
    font-size: 14px;
    margin-bottom: 18px;
}

.tree-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 18px;
}

.tree-summary-card {
    padding: 15px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
}

.tree-summary-card span {
    display: block;
    font-size: 12px;
    color: #6b7280;
}

.tree-summary-card strong {
    display: block;
    margin-top: 5px;
    font-size: 20px;
    color: #111827;
}


/* NODE */

.tree-nodes {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.tree-node-card {
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    overflow: hidden;
}

.tree-node-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    background: #f8fafc;
}

.node-type {
    font-size: 10px;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 5px;
    background: #e5e7eb;
}

.tree-node-body {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    padding: 15px;
}

.node-data span {
    display: block;
    font-size: 11px;
    color: #9ca3af;
    margin-bottom: 4px;
}

.node-data strong {
    font-size: 13px;
    color: #374151;
}


/* TERMINAL */

.detail-terminal {
    background: #111827;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 25px;
}

.detail-terminal-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    background: #1f2937;
    color: #ffffff;
}

.terminal-dots {
    display: flex;
    gap: 5px;
}

.terminal-dots span {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #9ca3af;
}

.terminal-status {
    margin-left: auto;
    font-size: 11px;
    color: #86efac;
}

.detail-terminal-body {
    margin: 0;
    padding: 18px;
    color: #d1d5db;
    font-family: Consolas, monospace;
    font-size: 13px;
    line-height: 1.6;
    white-space: pre-wrap;
    max-height: 500px;
    overflow: auto;
}


/* ERROR */

.training-error {
    padding: 15px;
    border-radius: 8px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

</style>


<div class="training-detail-page">

    <!-- HEADER -->

    <div class="training-header">

        <h2>
            Detail Pelatihan Model
        </h2>

        <p>
            Informasi proses pembentukan Random Forest
            berdasarkan model yang telah dilatih.
        </p>

    </div>


    <!-- INFORMASI MODEL -->

    <div class="model-info-grid">

        <div class="model-info-card">

            <span>
                Jumlah Decision Tree
            </span>

            <strong id="infoTrees">
                -
            </strong>

        </div>


        <div class="model-info-card">

            <span>
                Jumlah Fitur
            </span>

            <strong id="infoFeatures">
                -
            </strong>

        </div>


        <div class="model-info-card">

            <span>
                Jumlah Kelas
            </span>

            <strong id="infoClasses">
                -
            </strong>

        </div>


        <div class="model-info-card">

            <span>
                Status Model
            </span>

            <strong id="infoStatus">
                Memuat...
            </strong>

        </div>

    </div>


    <!-- FITUR -->

    <div class="training-section">

        <h3>
            Fitur yang Digunakan
        </h3>

        <div class="training-section-description">
            Variabel input yang digunakan oleh Decision Tree
            dalam Random Forest.
        </div>


        <div id="featureList" class="feature-list">

            <div>
                Memuat fitur model...
            </div>

        </div>

    </div>


    <!-- DECISION TREE -->

    <div class="training-section">

        <h3>
            Decision Tree
        </h3>

        <div class="training-section-description">
            Pilih salah satu Decision Tree untuk melihat
            struktur node aktual dari model.
        </div>


        <select id="treeSelector" class="tree-selector">

            <option value="">
                Memuat Decision Tree...
            </option>

        </select>


        <div class="tree-summary">

            <div class="tree-summary-card">

                <span>
                    Decision Tree
                </span>

                <strong id="selectedTree">
                    -
                </strong>

            </div>


            <div class="tree-summary-card">

                <span>
                    Jumlah Node
                </span>

                <strong id="selectedNodes">
                    -
                </strong>

            </div>


            <div class="tree-summary-card">

                <span>
                    Maximum Depth
                </span>

                <strong id="selectedDepth">
                    -
                </strong>

            </div>

        </div>


        <div id="treeNodes" class="tree-nodes">

            <div>
                Pilih Decision Tree untuk melihat node.
            </div>

        </div>

    </div>


    <!-- TERMINAL -->

    <div class="training-section">

        <h3>
            Terminal Training
        </h3>

        <div class="training-section-description">
            Output aktual dari train_model.py.
        </div>


        <div class="detail-terminal">

            <div class="detail-terminal-header">

                <div class="terminal-dots">

                    <span></span>
                    <span></span>
                    <span></span>

                </div>

                <strong>
                    train_model.py
                </strong>

                <span class="terminal-status">
                    COMPLETED
                </span>

            </div>


            <pre class="detail-terminal-body"><?= htmlspecialchars($trainingLog) ?></pre>

        </div>

    </div>


    <!-- ACTION -->

    <div>

        <a
            href="index.php?page=dataset_testing"
            class="btn btn-secondary"
        >
            Kembali ke Dataset
        </a>

    </div>

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const infoTrees =
        document.getElementById("infoTrees");

    const infoFeatures =
        document.getElementById("infoFeatures");

    const infoClasses =
        document.getElementById("infoClasses");

    const infoStatus =
        document.getElementById("infoStatus");

    const featureList =
        document.getElementById("featureList");

    const treeSelector =
        document.getElementById("treeSelector");

    const selectedTree =
        document.getElementById("selectedTree");

    const selectedNodes =
        document.getElementById("selectedNodes");

    const selectedDepth =
        document.getElementById("selectedDepth");

    const treeNodes =
        document.getElementById("treeNodes");


    let trainingData = null;


    /*
     * Ambil data dari AJAX
     */

    fetch("ajax/detail_training.php", {

        method: "GET",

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
            "Detail training:",
            data
        );


        if (!data.status) {

            throw new Error(
                data.message ||
                "Gagal mengambil detail model."
            );

        }


        trainingData = data;


        tampilkanInformasiModel(data);

        tampilkanFitur(
            data.model.features
        );

        tampilkanDaftarTree(
            data.trees
        );

    })

    .catch(function (error) {

        console.error(
            "Detail training error:",
            error
        );


        infoStatus.innerText =
            "Gagal";


        featureList.innerHTML =
            '<div class="training-error">' +
            'Gagal memuat detail model: ' +
            error.message +
            '</div>';


        treeNodes.innerHTML =
            '<div class="training-error">' +
            error.message +
            '</div>';

    });


    /*
     * Informasi model
     */

    function tampilkanInformasiModel(data) {

        infoTrees.innerText =
            data.model.n_estimators;

        infoFeatures.innerText =
            data.model.n_features;

        infoClasses.innerText =
            data.model.classes.length;

        infoStatus.innerText =
            "Aktif";

    }


    /*
     * Menampilkan fitur
     */

    function tampilkanFitur(features) {

        featureList.innerHTML = "";


        features.forEach(function (
            feature,
            index
        ) {

            const item =
                document.createElement("div");


            item.className =
                "feature-item";


            item.innerHTML = `

                <span class="feature-number">
                    ${index + 1}
                </span>

                <span class="feature-name">
                    ${formatFeatureName(feature)}
                </span>

                <span class="feature-code">
                    ${feature}
                </span>

            `;


            featureList.appendChild(item);

        });

    }


    /*
     * Daftar 100 Decision Tree
     */

    function tampilkanDaftarTree(trees) {

        treeSelector.innerHTML = `

            <option value="">
                -- Pilih Decision Tree --
            </option>

        `;


        trees.forEach(function (
            tree,
            index
        ) {

            const option =
                document.createElement("option");


            option.value = index;


            option.textContent =
                "Decision Tree " +
                tree.tree_id +
                " — " +
                tree.node_count +
                " node";


            treeSelector.appendChild(option);

        });

    }


    /*
     * Ketika tree dipilih
     */

    treeSelector.addEventListener(
        "change",
        function () {

            const index =
                parseInt(this.value);


            if (isNaN(index)) {

                selectedTree.innerText = "-";

                selectedNodes.innerText = "-";

                selectedDepth.innerText = "-";


                treeNodes.innerHTML =
                    "<div>" +
                    "Pilih Decision Tree untuk melihat node." +
                    "</div>";

                return;

            }


            const tree =
                trainingData.trees[index];


            tampilkanDetailTree(tree);

        }
    );


    /*
     * Detail tree
     */

    function tampilkanDetailTree(tree) {

        selectedTree.innerText =
            "Tree " + tree.tree_id;


        selectedNodes.innerText =
            tree.node_count;


        selectedDepth.innerText =
            tree.max_depth;


        treeNodes.innerHTML = "";


        tree.nodes.forEach(function (node) {

            const card =
                document.createElement("div");


            card.className =
                "tree-node-card";


            const featureText =
                node.feature
                    ? formatFeatureName(
                        node.feature
                    )
                    : "Leaf Node";


            const thresholdText =
                node.threshold !== null
                    ? Number(
                        node.threshold
                    ).toFixed(4)
                    : "-";


            const nodeType =
                node.is_leaf
                    ? "LEAF"
                    : "SPLIT";


            card.innerHTML = `

                <div class="tree-node-header">

                    <strong>
                        Node ${node.node_id}
                    </strong>

                    <span class="node-type">
                        ${nodeType}
                    </span>

                </div>


                <div class="tree-node-body">

                    <div class="node-data">

                        <span>
                            Feature
                        </span>

                        <strong>
                            ${featureText}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Threshold
                        </span>

                        <strong>
                            ${thresholdText}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Gini
                        </span>

                        <strong>
                            ${Number(
                                node.gini
                            ).toFixed(4)}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Samples
                        </span>

                        <strong>
                            ${node.samples}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Left Child
                        </span>

                        <strong>
                            ${node.left_child}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Right Child
                        </span>

                        <strong>
                            ${node.right_child}
                        </strong>

                    </div>


                    <div class="node-data">

                        <span>
                            Predicted Class
                        </span>

                        <strong>
                            ${node.class ?? "-"}
                        </strong>

                    </div>

                </div>

            `;


            treeNodes.appendChild(card);

        });

    }


    /*
     * Nama feature
     */

    function formatFeatureName(feature) {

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


        return names[feature] || feature;

    }

});

</script>