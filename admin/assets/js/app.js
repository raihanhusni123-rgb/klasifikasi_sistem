document.addEventListener("DOMContentLoaded", function () {
    const formKuesioner = document.getElementById("formKuesioner");

    if (formKuesioner) {
        formKuesioner.addEventListener("submit", function (e) {
            e.preventDefault();

            const formData = new FormData(formKuesioner);

            fetch(BASE_URL + "ajax/kuesioner.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const alertBox = document.getElementById("alertKuesioner");

                alertBox.innerHTML = `
                    <div class="alert ${data.status ? 'alert-success' : 'alert-danger'}">
                        ${data.message}
                    </div>
                `;

                if (data.status) {
                    formKuesioner.reset();
                    setTimeout(() => location.reload(), 800);
                }
            });
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".btn-delete-dataset").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;

            if (!confirm("Yakin ingin menghapus data ini?")) {
                return;
            }

            const formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", id);

            fetch(BASE_URL + "ajax/dataset.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);

                if (data.status) {
                    location.reload();
                }
            });
        });
    });

    const deleteAllButton = document.getElementById("btnDeleteAllDataset");
    const importForm = document.getElementById("formImportDataset");
    const datasetAlert = document.getElementById("alertDataset");
    const importFile = document.getElementById("fileImportDataset");
    const datasetFileName = document.getElementById("datasetFileName");

    function showDatasetMessage(data, showReloadButton = false) {
        if (!datasetAlert) return;
        datasetAlert.innerHTML = "";

        const alert = document.createElement("div");
        alert.className = `alert ${data.status ? 'alert-success' : 'alert-danger'}`;

        const message = document.createElement("span");
        message.textContent = `${data.status ? 'Berhasil: ' : 'Gagal: '}${data.message}`;
        alert.appendChild(message);

        if (showReloadButton) {
            const reloadButton = document.createElement("button");
            reloadButton.type = "button";
            reloadButton.className = "btn btn-success btn-sm";
            reloadButton.textContent = "Muat Ulang Data";
            reloadButton.addEventListener("click", () => location.reload());
            alert.appendChild(reloadButton);
        }

        datasetAlert.appendChild(alert);
        datasetAlert.scrollIntoView({ behavior: "smooth", block: "center" });
    }

    async function readDatasetResponse(response) {
        const responseText = await response.text();
        let data;

        try {
            data = JSON.parse(responseText);
        } catch (error) {
            throw new Error("Server tidak memberikan respons yang valid. Periksa format dan ukuran file CSV.");
        }

        if (!response.ok) {
            throw new Error(data.message || `Server error (${response.status})`);
        }

        return data;
    }

    if (importFile) {
        importFile.addEventListener("change", function () {
            datasetFileName.textContent = this.files.length ? this.files[0].name : "Pilih file CSV";
        });
    }

    if (deleteAllButton) {
        deleteAllButton.addEventListener("click", function () {
            if (!confirm("Yakin ingin menghapus SEMUA dataset dan hasil klasifikasi? Tindakan ini tidak dapat dibatalkan.")) {
                return;
            }

            const confirmation = prompt('Ketik HAPUS SEMUA untuk melanjutkan:');
            if (confirmation !== 'HAPUS SEMUA') {
                showDatasetMessage({ status: false, message: 'Konfirmasi tidak sesuai. Penghapusan dibatalkan.' });
                return;
            }

            const formData = new FormData();
            formData.append("action", "delete_all");
            deleteAllButton.disabled = true;
            deleteAllButton.textContent = "Menghapus...";

            fetch(BASE_URL + "ajax/dataset.php", { method: "POST", body: formData })
                .then(readDatasetResponse)
                .then(data => {
                    showDatasetMessage(data);
                    if (data.status) setTimeout(() => location.reload(), 800);
                })
                .catch(error => showDatasetMessage({ status: false, message: error.message || 'Terjadi kesalahan saat menghapus dataset.' }))
                .finally(() => {
                    deleteAllButton.disabled = false;
                    deleteAllButton.textContent = "Hapus Semua Data";
                });
        });
    }

    if (importForm) {
        importForm.addEventListener("submit", function (event) {
            event.preventDefault();
            const submitButton = importForm.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.textContent = "Mengimport...";

            fetch(BASE_URL + "ajax/dataset.php", { method: "POST", body: new FormData(importForm) })
                .then(readDatasetResponse)
                .then(data => {
                    showDatasetMessage(data, data.status);
                    if (data.status) {
                        importForm.reset();
                        datasetFileName.textContent = "Pilih file CSV";
                    }
                })
                .catch(error => showDatasetMessage({ status: false, message: error.message || 'File gagal diimport.' }))
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.textContent = "Import CSV";
                });
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {

    const btnProses = document.getElementById("btnProsesKlasifikasi");

    if (!btnProses) return;


    // ==========================================================
    // ELEMENT TRAINING
    // ==========================================================

    const trainingPanel =
        document.getElementById("trainingPanel");

    const progressBar =
        document.getElementById("trainingProgressBar");

    const percent =
        document.getElementById("trainingPercent");

    const status =
        document.getElementById("trainingStatus");

    const trainingDetailButton =
        document.getElementById("trainingDetailButton");

    const trainingSpinner =
        document.querySelector(".training-spinner");


    // ==========================================================
    // STEP TRAINING
    // ==========================================================

    const steps = [
        document.getElementById("stepDataset"),
        document.getElementById("stepSplit"),
        document.getElementById("stepForest"),
        document.getElementById("stepModel"),
        document.getElementById("stepFinish")
    ];


    // ==========================================================
    // VARIABLE ANIMASI
    // ==========================================================

    let loadingInterval = null;


    // ==========================================================
    // FUNGSI SET STEP
    // ==========================================================

    function setStep(index, progress, text) {

        steps.forEach(function (step, i) {

            if (!step) return;


            // Hapus status active
            step.classList.remove("active");


            // Step sebelumnya menjadi completed
            if (i < index) {

                step.classList.add("completed");

            } else {

                step.classList.remove("completed");

            }

        });


        // Aktifkan step saat ini
        if (steps[index]) {

            steps[index].classList.add("active");

        }


        // Update progress
        if (progressBar) {

            progressBar.style.width = progress + "%";

        }


        if (percent) {

            percent.innerText = progress + "%";

        }


        // Update status
        if (status) {

            status.innerText = text;

        }

    }


    // ==========================================================
    // RESET TRAINING
    // ==========================================================

    function resetTraining() {

        // Hentikan interval lama
        if (loadingInterval !== null) {

            clearInterval(loadingInterval);

            loadingInterval = null;

        }


        // Reset progress
        if (progressBar) {

            progressBar.style.width = "0%";

        }


        if (percent) {

            percent.innerText = "0%";

        }


        if (status) {

            status.innerText =
                "Menyiapkan proses training...";

        }


        // Reset semua step
        steps.forEach(function (step) {

            if (!step) return;

            step.classList.remove("active");
            step.classList.remove("completed");

        });


        // Spinner kembali berputar
        if (trainingSpinner) {

            trainingSpinner.classList.remove("stopped");

        }


        // Tombol detail disembunyikan
        if (trainingDetailButton) {

            trainingDetailButton.style.display = "none";

        }

    }


    // ==========================================================
    // ANIMASI PROGRESS SAAT TRAINING
    // ==========================================================
    //
    // Progress bergerak dari 55% sampai 95%.
    //
    // 95% BUKAN berarti training selesai.
    //
    // Setelah mencapai 95%, progress berhenti
    // dan menunggu response dari train_model.py.
    //
    // 100% hanya diberikan setelah Python selesai.
    // ==========================================================

    function startLoadingAnimation() {

        // Hentikan interval sebelumnya
        if (loadingInterval !== null) {

            clearInterval(loadingInterval);

        }


        let progress = 55;


        loadingInterval = setInterval(function () {

            if (progress < 95) {

                progress++;

                if (progressBar) {

                    progressBar.style.width =
                        progress + "%";

                }


                if (percent) {

                    percent.innerText =
                        progress + "%";

                }

            }

        }, 300);

    }


    // ==========================================================
    // HENTIKAN ANIMASI
    // ==========================================================

    function stopLoadingAnimation() {

        if (loadingInterval !== null) {

            clearInterval(loadingInterval);

            loadingInterval = null;

        }


        // Hentikan spinner
        if (trainingSpinner) {

            trainingSpinner.classList.add("stopped");

        }

    }


    // ==========================================================
    // TRAINING BERHASIL
    // ==========================================================

    function trainingSuccess() {

        /*
        ----------------------------------------------------------
        Hentikan animasi progress
        ----------------------------------------------------------
        */

        stopLoadingAnimation();


        /*
        ----------------------------------------------------------
        STEP 4
        ----------------------------------------------------------
        */

        setStep(
            3,
            90,
            "Model Random Forest berhasil dibuat. Menyimpan model..."
        );


        /*
        ----------------------------------------------------------
        Berikan sedikit waktu untuk menampilkan
        tahap penyimpanan model.
        ----------------------------------------------------------
        */

        setTimeout(function () {


            /*
            ------------------------------------------------------
            STEP 5
            ------------------------------------------------------
            */

            setStep(
                4,
                100,
                "Training Random Forest berhasil!"
            );


            /*
            ------------------------------------------------------
            Semua step selesai
            ------------------------------------------------------
            */

            steps.forEach(function (step) {

                if (!step) return;

                step.classList.remove("active");
                step.classList.add("completed");

            });


            /*
            ------------------------------------------------------
            Pastikan spinner berhenti
            ------------------------------------------------------
            */

            if (trainingSpinner) {

                trainingSpinner.classList.add("stopped");

            }


            /*
            ------------------------------------------------------
            Tampilkan tombol detail
            ------------------------------------------------------
            */

            if (trainingDetailButton) {

                trainingDetailButton.style.display = "block";

            }


            /*
            ------------------------------------------------------
            Aktifkan kembali tombol Latih Model
            ------------------------------------------------------
            */

            btnProses.disabled = false;

            btnProses.innerText = "Latih Model";


        }, 700);

    }


    // ==========================================================
    // TRAINING GAGAL
    // ==========================================================

    function trainingFailed(message) {

        /*
        ----------------------------------------------------------
        Hentikan loading
        ----------------------------------------------------------
        */

        stopLoadingAnimation();


        /*
        ----------------------------------------------------------
        Reset progress
        ----------------------------------------------------------
        */

        if (progressBar) {

            progressBar.style.width = "0%";

        }


        if (percent) {

            percent.innerText = "0%";

        }


        /*
        ----------------------------------------------------------
        Tampilkan pesan error
        ----------------------------------------------------------
        */

        if (status) {

            status.innerText =
                message ||
                "Training Random Forest gagal.";

        }


        /*
        ----------------------------------------------------------
        Tandai step forest gagal
        ----------------------------------------------------------
        */

        if (steps[2]) {

            steps[2].classList.remove("active");

        }


        /*
        ----------------------------------------------------------
        Tombol detail tetap disembunyikan
        ----------------------------------------------------------
        */

        if (trainingDetailButton) {

            trainingDetailButton.style.display = "none";

        }


        /*
        ----------------------------------------------------------
        Aktifkan kembali tombol training
        ----------------------------------------------------------
        */

        btnProses.disabled = false;

        btnProses.innerText = "Latih Model";

    }


    // ==========================================================
    // TOMBOL LATIH MODEL
    // ==========================================================

    btnProses.addEventListener("click", function () {


        /*
        ----------------------------------------------------------
        Konfirmasi
        ----------------------------------------------------------
        */

        if (!confirm(
            "Jalankan proses training Random Forest menggunakan 400 data latih?"
        )) {

            return;

        }


        /*
        ----------------------------------------------------------
        Tampilkan training panel
        ----------------------------------------------------------
        */

        if (trainingPanel) {

            trainingPanel.style.display = "block";

        }


        /*
        ----------------------------------------------------------
        Reset training
        ----------------------------------------------------------
        */

        resetTraining();


        /*
        ----------------------------------------------------------
        Disable tombol
        ----------------------------------------------------------
        */

        btnProses.disabled = true;

        btnProses.innerText =
            "Sedang Melatih...";


        /*
        ----------------------------------------------------------
        STEP 1
        ----------------------------------------------------------
        */

        setStep(
            0,
            10,
            "Menyiapkan 500 dataset..."
        );


        /*
        ----------------------------------------------------------
        STEP 2
        ----------------------------------------------------------
        */

        setTimeout(function () {

            setStep(
                1,
                30,
                "Membagi dataset menjadi 400 data latih dan 100 data uji..."
            );

        }, 500);


        /*
        ----------------------------------------------------------
        STEP 3
        ----------------------------------------------------------
        */

        setTimeout(function () {


            setStep(
                2,
                55,
                "Membangun Random Forest dengan 100 Decision Tree..."
            );


            /*
            ------------------------------------------------------
            Mulai animasi progress
            ------------------------------------------------------
            */

            startLoadingAnimation();


            /*
            ------------------------------------------------------
            Jalankan train_model.py melalui PHP
            ------------------------------------------------------
            */

            fetch("ajax/latih_model.php", {

                method: "POST",

                headers: {

                    "X-Requested-With":
                        "XMLHttpRequest"

                }

            })


            /*
            ------------------------------------------------------
            Cek response HTTP
            ------------------------------------------------------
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
            ------------------------------------------------------
            Response dari PHP
            ------------------------------------------------------
            */

            .then(function (data) {

                console.log(
                    "Training response:",
                    data
                );


                /*
                --------------------------------------------------
                TRAINING BERHASIL
                --------------------------------------------------
                */

                if (data.status === true) {

                    trainingSuccess();

                }


                /*
                --------------------------------------------------
                TRAINING GAGAL
                --------------------------------------------------
                */

                else {

                    console.error(
                        "Output Python:",
                        data.output
                    );


                    trainingFailed(

                        data.message ||
                        "Training Random Forest gagal."

                    );

                }

            })


            /*
            ------------------------------------------------------
            ERROR FETCH / PHP / JSON
            ------------------------------------------------------
            */

            .catch(function (error) {

                console.error(
                    "Training error:",
                    error
                );


                trainingFailed(
                    "Terjadi kesalahan saat menjalankan training."
                );

            });


        }, 1000);

    });

});

function loadEvaluasi()
{
    const container = document.getElementById("evaluasiContainer");

    if (!container) return;

    fetch(BASE_URL + "ajax/evaluasi.php")
    .then(res => res.json())
    .then(data => {

        if (!data.status) {
            return;
        }

        console.log("Evaluasi Loaded", data.data);

    });
}

document.addEventListener("DOMContentLoaded", function () {

    loadEvaluasi();

});
function loadLaporan()
{
    const reportArea = document.querySelector(".report-area");

    if (!reportArea) return;

    fetch(BASE_URL + "ajax/laporan.php")
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            console.log("Laporan Loaded", data.data);
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    loadLaporan();
});


document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.querySelector(
        '.sidebar-dropdown-toggle'
    );

    const menu = document.querySelector(
        '.sidebar-dropdown-menu'
    );

    const arrow = document.querySelector(
        '.dropdown-arrow'
    );


    if (toggle && menu) {

        toggle.addEventListener('click', function () {

            menu.classList.toggle('show');

            if (arrow) {
                arrow.style.transform =
                    menu.classList.contains('show')
                    ? 'rotate(180deg)'
                    : 'rotate(0deg)';
            }

        });

    }

});

/* =========================================
   TAB DATASET DATA LATIH / DATA UJI
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".dataset-tab");
    const contents = document.querySelectorAll(".dataset-tab-content");

    if (!tabs.length || !contents.length) {
        return;
    }

    tabs.forEach(function (tab) {

        tab.addEventListener("click", function () {

            const targetId = this.getAttribute("data-tab");

            // Hapus active dari semua tab
            tabs.forEach(function (item) {
                item.classList.remove("active");
            });

            // Sembunyikan semua isi tab
            contents.forEach(function (content) {
                content.classList.remove("active");
            });

            // Aktifkan tab yang dipilih
            this.classList.add("active");

            // Tampilkan isi tab
            const targetContent =
                document.getElementById(targetId);

            if (targetContent) {
                targetContent.classList.add("active");
            }

        });

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const refreshButton =
        document.getElementById("btnRefreshDataset");

    if (!refreshButton) return;

    refreshButton.addEventListener("click", function () {

        refreshButton.disabled = true;
        refreshButton.textContent = "Memuat...";

        location.reload();

    });

});
