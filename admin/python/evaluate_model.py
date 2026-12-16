import mysql.connector
import numpy as np
import os
import json
import joblib
import sys
import matplotlib.pyplot as plt

from sklearn.metrics import (
    accuracy_score,
    precision_score,
    recall_score,
    f1_score,
    confusion_matrix,
    classification_report
)


# =========================================================
# KONFIGURASI DATABASE
# =========================================================

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "db_ojek_random_forest"
}


# =========================================================
# LOKASI FILE
# =========================================================

BASE_DIR = os.path.dirname(
    os.path.abspath(__file__)
)


# File model Random Forest
MODEL_FILE = os.path.join(
    BASE_DIR,
    "random_forest_model.pkl"
)


# File yang berisi 100 ID data testing
TEST_IDS_FILE = os.path.join(
    BASE_DIR,
    "test_ids.json"
)


# =========================================================
# KONFIGURASI DATASET
# =========================================================

TOTAL_DATA = 500
JUMLAH_DATA_LATIH = 400
JUMLAH_DATA_UJI = 100


# =========================================================
# FITUR
# =========================================================

FEATURES = [
    "kondisi_driver",
    "ketepatan_waktu",
    "sikap_driver",
    "kenyamanan_berkendara",
    "komunikasi",
    "harga",
    "keamanan_berkendara",
    "aturan_berkendara",
    "kondisi_kendaraan"
]


# =========================================================
# LABEL
# =========================================================

LABELS = [
    "Baik",
    "Cukup Baik",
    "Kurang Baik"
]


# =========================================================
# LOG TERMINAL
# =========================================================

def log(message=""):
    print(message, flush=True)


# =========================================================
# KONEKSI DATABASE
# =========================================================

def connect_db():

    return mysql.connector.connect(
        **DB_CONFIG
    )


# =========================================================
# MEMBACA TEST_IDS.JSON
# =========================================================

def load_test_ids():

    if not os.path.exists(TEST_IDS_FILE):

        raise FileNotFoundError(
            "File test_ids.json tidak ditemukan. "
            "Silakan lakukan training model terlebih dahulu."
        )

    with open(
        TEST_IDS_FILE,
        "r",
        encoding="utf-8"
    ) as file:

        data = json.load(file)

    # Mengambil bagian test_ids
    test_ids = data.get(
        "test_ids",
        []
    )

    if not isinstance(test_ids, list):

        raise ValueError(
            "Format test_ids.json tidak valid."
        )

    if len(test_ids) == 0:

        raise ValueError(
            "Tidak terdapat ID data testing "
            "di dalam test_ids.json."
        )

    # Pastikan semua ID berupa integer
    try:

        test_ids = [
            int(test_id)
            for test_id in test_ids
        ]

    except (TypeError, ValueError):

        raise ValueError(
            "Terdapat ID testing yang tidak valid."
        )

    return test_ids


# =========================================================
# MENGAMBIL DATA BERDASARKAN ID
# =========================================================

def get_testing_data(
    cursor,
    test_ids
):

    if len(test_ids) == 0:

        return []

    # Membuat placeholder:
    # %s,%s,%s,... sesuai jumlah ID
    placeholders = ",".join(
        ["%s"] * len(test_ids)
    )

    query = f"""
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
            kondisi_kendaraan,
            label
        FROM tbl_kuesioner
        WHERE id IN ({placeholders})
        AND label IS NOT NULL
        AND label != ''
        ORDER BY id ASC
    """

    cursor.execute(
        query,
        test_ids
    )

    return cursor.fetchall()


# =========================================================
# MENYIAPKAN DATA TESTING
# =========================================================

def prepare_testing_data(
    testing_rows
):

    X_test = []
    y_test = []
    ids = []
    names = []

    for row in testing_rows:

        # 9 variabel X
        X_test.append([

            int(row[feature])

            for feature in FEATURES

        ])

        # Ground Truth / Y
        y_test.append(
            row["label"]
        )

        # ID
        ids.append(
            row["id"]
        )

        # Nama driver
        names.append(
            row["nama_driver"]
        )

    X_test = np.array(
        X_test,
        dtype=int
    )

    y_test = np.array(
        y_test
    )

    return (
        X_test,
        y_test,
        ids,
        names
    )


# =========================================================
# MENYIMPAN HASIL PREDIKSI
# =========================================================

def save_predictions(
    cursor,
    conn,
    ids,
    y_pred,
    probabilities
):
    """
    Menyimpan hasil prediksi setiap data uji
    ke tbl_hasil_klasifikasi.
    """

    try:

        log("")
        log(
            "[8A] Menyimpan hasil prediksi ke database..."
        )

        # -------------------------------------------------
        # HAPUS HASIL PREDIKSI LAMA
        # -------------------------------------------------

        for kuesioner_id in ids:

            cursor.execute(
                """
                DELETE FROM tbl_hasil_klasifikasi
                WHERE kuesioner_id = %s
                """,
                (
                    int(kuesioner_id),
                )
            )

        log(
            f"    Hasil prediksi lama dibersihkan "
            f"untuk {len(ids)} data."
        )

        # -------------------------------------------------
        # INSERT HASIL PREDIKSI BARU
        # -------------------------------------------------

        for i in range(len(ids)):

            kuesioner_id = int(
                ids[i]
            )

            hasil_prediksi = str(
                y_pred[i]
            )

            # Confidence dalam persen
            confidence = (
                float(
                    np.max(
                        probabilities[i]
                    )
                ) * 100
            )

            cursor.execute(
                """
                INSERT INTO tbl_hasil_klasifikasi
                (
                    kuesioner_id,
                    hasil_klasifikasi,
                    confidence
                )
                VALUES
                (
                    %s,
                    %s,
                    %s
                )
                """,
                (
                    kuesioner_id,
                    hasil_prediksi,
                    round(
                        confidence,
                        2
                    )
                )
            )

        # -------------------------------------------------
        # COMMIT
        # -------------------------------------------------

        conn.commit()

        log(
            f"    [OK] {len(ids)} hasil prediksi "
            f"berhasil disimpan."
        )

        log(
            "    [OK] Tabel: tbl_hasil_klasifikasi"
        )

        return True

    except Exception as e:

        # Batalkan seluruh perubahan jika terjadi error
        conn.rollback()

        log("")
        log(
            "    [ERROR] Gagal menyimpan hasil prediksi."
        )

        log(
            f"    Detail error: {str(e)}"
        )

        return False


# =========================================================
# MENYIMPAN HASIL EVALUASI
# =========================================================

def save_evaluation(
    cursor,
    conn,
    accuracy,
    precision,
    recall,
    f1,
    train_data,
    test_data,
    true_positive,
    true_negative,
    false_positive,
    false_negative
):

    query = """
        INSERT INTO tbl_evaluasi_model (
            accuracy,
            precision_score,
            recall_score,
            f1_score,
            train_data,
            test_data,
            true_positive,
            true_negative,
            false_positive,
            false_negative
        )
        VALUES (
            %s,
            %s,
            %s,
            %s,
            %s,
            %s,
            %s,
            %s,
            %s,
            %s
        )
    """

    values = (
        round(float(accuracy), 2),
        round(float(precision), 2),
        round(float(recall), 2),
        round(float(f1), 2),
        int(train_data),
        int(test_data),
        int(true_positive),
        int(true_negative),
        int(false_positive),
        int(false_negative)
    )

    cursor.execute(
        query,
        values
    )

    conn.commit()

    return cursor.lastrowid


# =========================================================
# MENGHITUNG TP, TN, FP, FN MULTICLASS
# =========================================================

def calculate_confusion_values(
    cm
):

    total = int(
        cm.sum()
    )

    true_positive = int(
        np.trace(cm)
    )

    false_positive = int(
        cm.sum(axis=0).sum()
        - true_positive
    )

    false_negative = int(
        cm.sum(axis=1).sum()
        - true_positive
    )

    # Untuk multiclass,
    # TN dihitung dengan pendekatan one-vs-rest
    true_negative = 0

    for i in range(
        len(cm)
    ):

        tp_i = int(
            cm[i, i]
        )

        fn_i = int(
            cm[i, :].sum()
            - tp_i
        )

        fp_i = int(
            cm[:, i].sum()
            - tp_i
        )

        tn_i = (
            total
            - tp_i
            - fn_i
            - fp_i
        )

        true_negative += tn_i

    return (
        true_positive,
        true_negative,
        false_positive,
        false_negative
    )


# =========================================================
# MAIN
# =========================================================

def main():

    conn = None
    cursor = None

    try:

        # =====================================================
        # HEADER
        # =====================================================

        log(
            "=================================================="
        )

        log(
            "       RANDOM FOREST - EVALUASI MODEL"
        )

        log(
            "=================================================="
        )


        # =====================================================
        # 1. KONFIGURASI
        # =====================================================

        log("")
        log(
            "[1] Konfigurasi evaluasi"
        )

        log(
            f"    Total dataset     : "
            f"{TOTAL_DATA} data"
        )

        log(
            f"    Data training     : "
            f"{JUMLAH_DATA_LATIH} data"
        )

        log(
            f"    Data testing      : "
            f"{JUMLAH_DATA_UJI} data"
        )

        log(
            "    Penentuan testing : "
            "Berdasarkan ID"
        )

        log(
            f"    File ID testing   : "
            f"{TEST_IDS_FILE}"
        )


        # =====================================================
        # 2. MEMERIKSA MODEL
        # =====================================================

        log("")
        log(
            "[2] Memeriksa model Random Forest..."
        )

        if not os.path.exists(
            MODEL_FILE
        ):

            log("")
            log(
                "ERROR:"
            )

            log(
                "    File random_forest_model.pkl "
                "tidak ditemukan."
            )

            log(
                "    Silakan lakukan training "
                "model terlebih dahulu."
            )

            return 1


        # =====================================================
        # LOAD MODEL
        # =====================================================

        model = joblib.load(
            MODEL_FILE
        )

        log(
            "    [OK] Model berhasil dimuat."
        )

        log(
            f"    File : {MODEL_FILE}"
        )


        # =====================================================
        # 3. MEMBACA TEST_IDS.JSON
        # =====================================================

        log("")
        log(
            "[3] Membaca daftar ID data testing..."
        )

        test_ids = load_test_ids()

        log(
            f"    Jumlah ID ditemukan : "
            f"{len(test_ids)}"
        )


        # =====================================================
        # VALIDASI JUMLAH ID
        # =====================================================

        if len(test_ids) != JUMLAH_DATA_UJI:

            log("")
            log(
                "ERROR:"
            )

            log(
                f"    Jumlah ID testing : "
                f"{len(test_ids)}"
            )

            log(
                f"    Seharusnya       : "
                f"{JUMLAH_DATA_UJI}"
            )

            log(
                "    Evaluasi dibatalkan."
            )

            return 1


        # =====================================================
        # MENAMPILKAN ID TESTING
        # =====================================================

        log("")
        log(
            "    Daftar ID data testing:"
        )

        log(
            "    " + ", ".join(
                str(test_id)
                for test_id in test_ids
            )
        )


        # =====================================================
        # 4. KONEKSI DATABASE
        # =====================================================

        log("")
        log(
            "[4] Menghubungkan ke database..."
        )

        conn = connect_db()

        cursor = conn.cursor(
            dictionary=True
        )

        log(
            "    [OK] Berhasil terhubung ke database."
        )


        # =====================================================
        # 5. MENGAMBIL DATA BERDASARKAN ID
        # =====================================================

        log("")
        log(
            "[5] Mengambil data testing "
            "berdasarkan ID..."
        )

        testing_rows = get_testing_data(
            cursor,
            test_ids
        )

        log(
            f"    Data berhasil diambil : "
            f"{len(testing_rows)} data"
        )


        # =====================================================
        # VALIDASI DATA HASIL QUERY
        # =====================================================

        if len(testing_rows) != JUMLAH_DATA_UJI:

            log("")
            log(
                "ERROR:"
            )

            log(
                "    Jumlah data dari database "
                "tidak sesuai dengan jumlah ID."
            )

            log(
                f"    ID testing : "
                f"{len(test_ids)}"
            )

            log(
                f"    Data DB    : "
                f"{len(testing_rows)}"
            )


            # Mencari ID yang tidak ditemukan
            found_ids = {
                int(row["id"])
                for row in testing_rows
            }

            missing_ids = [
                test_id
                for test_id in test_ids
                if test_id not in found_ids
            ]

            if missing_ids:

                log("")
                log(
                    "    ID yang tidak ditemukan:"
                )

                log(
                    "    " + ", ".join(
                        str(test_id)
                        for test_id in missing_ids
                    )
                )

            log("")
            log(
                "    Evaluasi dibatalkan."
            )

            return 1


        # =====================================================
        # VALIDASI DUPLIKASI ID
        # =====================================================

        unique_ids = {
            int(row["id"])
            for row in testing_rows
        }

        if len(unique_ids) != JUMLAH_DATA_UJI:

            log("")
            log(
                "ERROR:"
            )

            log(
                "    Terdapat ID yang duplikat."
            )

            return 1


        # =====================================================
        # 6. MENYIAPKAN X_TEST DAN Y_TEST
        # =====================================================

        log("")
        log(
            "[6] Menyiapkan data pengujian..."
        )

        (
            X_test,
            y_test,
            ids,
            names
        ) = prepare_testing_data(
            testing_rows
        )

        log(
            f"    Jumlah data  : "
            f"{len(X_test)}"
        )

        log(
            f"    Jumlah fitur : "
            f"{X_test.shape[1]}"
        )


        # =====================================================
        # VALIDASI JUMLAH FITUR
        # =====================================================

        if X_test.shape[1] != len(FEATURES):

            log("")
            log(
                "ERROR:"
            )

            log(
                "    Jumlah fitur data testing "
                "tidak sesuai."
            )

            log(
                f"    Seharusnya : "
                f"{len(FEATURES)}"
            )

            log(
                f"    Ditemukan  : "
                f"{X_test.shape[1]}"
            )

            return 1

        # =========================================================
        # 7. GROUND TRUTH
        # =========================================================

        log("")
        log("[7] Menentukan Ground Truth...")

        log(
            "    Ground Truth berasal dari "
            "kolom 'label'"
        )

        log(
            "    pada tbl_kuesioner berdasarkan "
            "ID testing."
        )


        # =========================================================
        # DISTRIBUSI GROUND TRUTH
        # =========================================================

        log("")
        log("    Distribusi Ground Truth:")

        total_testing = len(y_test)

        jumlah_kelas = []
        persentase_kelas = []

        for label in LABELS:

            jumlah = int(
                np.sum(
                    y_test == label
                )
            )

            persentase = (
                jumlah / total_testing * 100
                if total_testing > 0
                else 0
            )

            jumlah_kelas.append(jumlah)
            persentase_kelas.append(persentase)

            log(
                f"      {label:<15} : "
                f"{jumlah:>3} data "
                f"({persentase:>6.2f}%)"
            )


        # =========================================================
        # GRAFIK DISTRIBUSI GROUND TRUTH
        # =========================================================

        plt.figure(figsize=(9, 6))
        GRAPH_LABELS = [
            "Good",
            "Fairly Good",
            "Poor"
        ]
        bars = plt.bar(
            LABELS,
            jumlah_kelas
        )

        plt.title(
            "Distribusi Ground Truth Data Testing",
            fontsize=14,
            fontweight="bold"
        )

        plt.xlabel(
            "Class"
        )

        plt.ylabel(
            "Total"
        )

        plt.ylim(
            0,
            max(jumlah_kelas) + 10
        )

        # Menampilkan jumlah dan persentase
        for bar, jumlah, persen in zip(
            bars,
            jumlah_kelas,
            persentase_kelas
        ):

            plt.text(
                bar.get_x() + bar.get_width() / 2,
                bar.get_height() + 1,
                f"{jumlah} data\n({persen:.2f}%)",
                ha="center",
                va="bottom",
                fontsize=11
            )

        plt.tight_layout()


        # =========================================================
        # MENYIMPAN GRAFIK
        # =========================================================

        GRAPH_FILE = os.path.join(
            BASE_DIR,
            "grafik_distribusi_ground_truth.png"
        )

        plt.savefig(
            GRAPH_FILE,
            dpi=300,
            bbox_inches="tight"
        )

        plt.close()

        log("")
        log(
            f"    [OK] Grafik distribusi berhasil dibuat:"
        )

        log(
            f"    {GRAPH_FILE}"
        )


        # =====================================================
        # 8. MELAKUKAN PREDIKSI
        # =====================================================

        log("")
        log(
            "[8] Melakukan prediksi terhadap "
            "100 data testing..."
        )

        y_pred = model.predict(
            X_test
        )

        probabilities = model.predict_proba(
            X_test
        )
        # =========================================================
        # DISTRIBUSI HASIL KLASIFIKASI
        # =========================================================

        log("")
        log("    Distribusi Hasil Klasifikasi:")

        total_prediksi = len(y_pred)

        jumlah_kelas_prediksi = []
        persentase_kelas_prediksi = []

        for label in LABELS:

            jumlah = int(
                np.sum(
                    y_pred == label
                )
            )

            persentase = (
                jumlah / total_prediksi * 100
                if total_prediksi > 0
                else 0
            )

            jumlah_kelas_prediksi.append(jumlah)
            persentase_kelas_prediksi.append(persentase)

            log(
                f"      {label:<15} : "
                f"{jumlah:>3} data "
                f"({persentase:>6.2f}%)"
            )


        # =========================================================
        # GRAFIK DISTRIBUSI HASIL KLASIFIKASI
        # =========================================================

        plt.figure(figsize=(9, 6))

        GRAPH_LABELS = [
            "Good",
            "Fairly Good",
            "Poor"
        ]

        bars = plt.bar(
            GRAPH_LABELS,
            jumlah_kelas_prediksi
        )

        plt.title(
            "Distribusi Hasil Klasifikasi Random Forest",
            fontsize=14,
            fontweight="bold"
        )

        plt.xlabel("Class")
        plt.ylabel("Total")

        plt.ylim(
            0,
            max(jumlah_kelas_prediksi) + 10
        )

        # Menampilkan jumlah dan persentase di atas batang
        for bar, jumlah, persen in zip(
            bars,
            jumlah_kelas_prediksi,
            persentase_kelas_prediksi
        ):

            plt.text(
                bar.get_x() + bar.get_width() / 2,
                bar.get_height() + 1,
                f"{jumlah} data\n({persen:.2f}%)",
                ha="center",
                va="bottom",
                fontsize=11
            )

        plt.tight_layout()


        # =========================================================
        # SIMPAN GRAFIK
        # =========================================================

        GRAPH_FILE = os.path.join(
            BASE_DIR,
            "grafik_distribusi_hasil_klasifikasi.png"
        )

        plt.savefig(
            GRAPH_FILE,
            dpi=300,
            bbox_inches="tight"
        )

        plt.close()

        log("")
        log(
            "    [OK] Grafik distribusi hasil klasifikasi berhasil dibuat:"
        )

        log(
            f"    {GRAPH_FILE}"
        )

        log(
            "    [OK] Prediksi selesai."
        )


        # =====================================================
        # 8A. MENYIMPAN HASIL PREDIKSI
        # =====================================================

        prediction_saved = save_predictions(
            cursor,
            conn,
            ids,
            y_pred,
            probabilities
        )

        if not prediction_saved:

            log("")
            log(
                "    Evaluasi dibatalkan karena "
                "hasil prediksi gagal disimpan."
            )

            return 1


        # =====================================================
        # 9. HASIL PREDIKSI
        # =====================================================

        log("")
        log(
            "[9] Hasil prediksi data testing:"
        )

        log("")

        log(
            "-" * 90
        )

        log(
            f"{'ID':<8}"
            f"{'Nama Driver':<30}"
            f"{'Ground Truth':<20}"
            f"{'Prediksi':<20}"
        )

        log(
            "-" * 90
        )

        for i in range(
            len(y_test)
        ):

            nama = str(
                names[i]
            )

            if len(nama) > 28:

                nama = (
                    nama[:28]
                    + ".."
                )

            log(
                f"{str(ids[i]):<8}"
                f"{nama:<30}"
                f"{str(y_test[i]):<20}"
                f"{str(y_pred[i]):<20}"
            )

        log(
            "-" * 90
        )


        # =====================================================
        # 10. PREDIKSI BENAR DAN SALAH
        # =====================================================

        jumlah_benar = int(
            np.sum(
                y_test == y_pred
            )
        )

        jumlah_salah = (
            len(y_test)
            - jumlah_benar
        )

        log("")
        log(
            "[10] Hasil prediksi"
        )

        log(
            f"    Prediksi benar : "
            f"{jumlah_benar} data"
        )

        log(
            f"    Prediksi salah : "
            f"{jumlah_salah} data"
        )


        # =====================================================
        # 11. ACCURACY
        # =====================================================

        log("")
        log(
            "[11] Menghitung Accuracy..."
        )

        accuracy = (
            accuracy_score(
                y_test,
                y_pred
            ) * 100
        )

        log(
            f"    Accuracy : "
            f"{accuracy:.2f}%"
        )


        # =====================================================
        # 12. PRECISION
        # =====================================================

        log("")
        log(
            "[12] Menghitung Precision..."
        )

        precision = (
            precision_score(
                y_test,
                y_pred,
                labels=LABELS,
                average="weighted",
                zero_division=0
            ) * 100
        )

        log(
            f"    Precision : "
            f"{precision:.2f}%"
        )


        # =====================================================
        # 13. RECALL
        # =====================================================

        log("")
        log(
            "[13] Menghitung Recall..."
        )

        recall = (
            recall_score(
                y_test,
                y_pred,
                labels=LABELS,
                average="weighted",
                zero_division=0
            ) * 100
        )

        log(
            f"    Recall : "
            f"{recall:.2f}%"
        )


        # =====================================================
        # 14. F1-SCORE
        # =====================================================

        log("")
        log(
            "[14] Menghitung F1-Score..."
        )

        f1 = (
            f1_score(
                y_test,
                y_pred,
                labels=LABELS,
                average="weighted",
                zero_division=0
            ) * 100
        )

        log(
            f"    F1-Score : "
            f"{f1:.2f}%"
        )


        # =====================================================
        # 15. CONFUSION MATRIX
        # =====================================================

        log("")
        log(
            "[15] Membentuk Confusion Matrix..."
        )

        cm = confusion_matrix(
            y_test,
            y_pred,
            labels=LABELS
        )

        # =========================================================
        # GRAFIK CONFUSION MATRIX
        # =========================================================

        plt.figure(figsize=(8, 6))

        plt.imshow(
            cm,
            interpolation="nearest"
        )

        plt.title(
            "Confusion Matrix",
            fontsize=14,
            fontweight="bold"
        )

        plt.colorbar()

        tick_marks = np.arange(
            len(LABELS)
        )

        plt.xticks(
            tick_marks,
            ["Good", "Fairly Good", "Poor"],
            rotation=0
        )

        plt.yticks(
            tick_marks,
            ["Good", "Fairly Good", "Poor"]
        )

        plt.xlabel(
            "Predicted Class"
        )

        plt.ylabel(
            "Actual Class"
        )

        # Menampilkan nilai pada setiap sel
        threshold = cm.max() / 2.0

        for i in range(cm.shape[0]):

            for j in range(cm.shape[1]):

                plt.text(
                    j,
                    i,
                    format(cm[i, j], "d"),
                    horizontalalignment="center",
                    verticalalignment="center"
                )

        plt.tight_layout()

        # =========================================================
        # SIMPAN GRAFIK CONFUSION MATRIX
        # =========================================================

        CONFUSION_MATRIX_FILE = os.path.join(
            BASE_DIR,
            "grafik_confusion_matrix.png"
        )

        plt.savefig(
            CONFUSION_MATRIX_FILE,
            dpi=300,
            bbox_inches="tight"
        )

        plt.close()

        log("")
        log(
            "    [OK] Grafik Confusion Matrix berhasil dibuat:"
        )

        log(
            f"    {CONFUSION_MATRIX_FILE}"
        )

        # =====================================================
        # MENAMPILKAN CONFUSION MATRIX
        # =====================================================

        log("")
        log(
            "=================================================="
        )

        log(
            "              CONFUSION MATRIX"
        )

        log(
            "=================================================="
        )

        log("")

        log(
            "                 PREDIKSI"
        )

        log(
            f"{'AKTUAL':<18}"
            f"{'Baik':>10}"
            f"{'Cukup Baik':>15}"
            f"{'Kurang Baik':>16}"
        )

        log(
            "-" * 59
        )

        for index, row_cm in enumerate(cm):

            log(
                f"{LABELS[index]:<18}"
                f"{row_cm[0]:>10}"
                f"{row_cm[1]:>15}"
                f"{row_cm[2]:>16}"
            )

        log(
            "-" * 59
        )


        # =====================================================
        # 16. TP TN FP FN
        # =====================================================

        log("")
        log(
            "[16] Menghitung TP, TN, FP, dan FN..."
        )

        (
            true_positive,
            true_negative,
            false_positive,
            false_negative
        ) = calculate_confusion_values(
            cm
        )

        log(
            f"    True Positive  : "
            f"{true_positive}"
        )

        log(
            f"    True Negative  : "
            f"{true_negative}"
        )

        log(
            f"    False Positive : "
            f"{false_positive}"
        )

        log(
            f"    False Negative : "
            f"{false_negative}"
        )


        # =====================================================
        # 17. CLASSIFICATION REPORT
        # =====================================================

        log("")
        log(
            "[17] Membentuk Classification Report..."
        )

        report = classification_report(
            y_test,
            y_pred,
            labels=LABELS,
            target_names=LABELS,
            zero_division=0
        )

        log("")
        log(
            "CLASSIFICATION REPORT"
        )

        log("")

        log(
            report
        )


        # =====================================================
        # 18. HASIL AKHIR
        # =====================================================

        log("")
        log(
            "=================================================="
        )

        log(
            "              HASIL EVALUASI MODEL"
        )

        log(
            "=================================================="
        )

        log("")

        log(
            f"Accuracy       : "
            f"{accuracy:.2f}%"
        )

        log(
            f"Precision      : "
            f"{precision:.2f}%"
        )

        log(
            f"Recall         : "
            f"{recall:.2f}%"
        )

        log(
            f"F1-Score       : "
            f"{f1:.2f}%"
        )

        log("")

        log(
            f"Data Training  : "
            f"{JUMLAH_DATA_LATIH}"
        )

        log(
            f"Data Testing   : "
            f"{JUMLAH_DATA_UJI}"
        )

        log("")

        log(
            f"True Positive  : "
            f"{true_positive}"
        )

        log(
            f"True Negative  : "
            f"{true_negative}"
        )

        log(
            f"False Positive : "
            f"{false_positive}"
        )

        log(
            f"False Negative : "
            f"{false_negative}"
        )


        # =====================================================
        # 19. MENYIMPAN EVALUASI
        # =====================================================

        log("")
        log(
            "[19] Menyimpan hasil evaluasi "
            "ke database..."
        )

        evaluation_id = save_evaluation(
            cursor=cursor,
            conn=conn,
            accuracy=accuracy,
            precision=precision,
            recall=recall,
            f1=f1,
            train_data=JUMLAH_DATA_LATIH,
            test_data=JUMLAH_DATA_UJI,
            true_positive=true_positive,
            true_negative=true_negative,
            false_positive=false_positive,
            false_negative=false_negative
        )

        log(
            "    [OK] Hasil evaluasi berhasil disimpan."
        )

        log(
            f"    ID evaluasi : "
            f"{evaluation_id}"
        )


        # =====================================================
        # 20. RINGKASAN
        # =====================================================

        log("")
        log(
            "=================================================="
        )

        log(
            "             EVALUASI SELESAI"
        )

        log(
            "=================================================="
        )

        log("")

        log(
            "Ringkasan:"
        )

        log(
            f"  Total dataset : "
            f"{TOTAL_DATA} data"
        )

        log(
            f"  Data training : "
            f"{JUMLAH_DATA_LATIH} data"
        )

        log(
            f"  Data testing  : "
            f"{JUMLAH_DATA_UJI} data"
        )

        log(
            f"  Prediksi benar: "
            f"{jumlah_benar} data"
        )

        log(
            f"  Prediksi salah: "
            f"{jumlah_salah} data"
        )

        log("")

        log(
            f"  Accuracy      : "
            f"{accuracy:.2f}%"
        )

        log(
            f"  Precision     : "
            f"{precision:.2f}%"
        )

        log(
            f"  Recall        : "
            f"{recall:.2f}%"
        )

        log(
            f"  F1-Score      : "
            f"{f1:.2f}%"
        )

        log("")

        log(
            "ID testing berasal dari:"
        )

        log(
            f"  {TEST_IDS_FILE}"
        )

        log("")

        log(
            "Hasil prediksi data testing telah disimpan ke:"
        )

        log(
            "  tbl_hasil_klasifikasi"
        )

        log("")

        log(
            "Hasil evaluasi model telah disimpan ke:"
        )

        log(
            "  tbl_evaluasi_model"
        )

        log("")

        log(
            "=================================================="
        )

        return 0


    # =========================================================
    # ERROR DATABASE
    # =========================================================

    except mysql.connector.Error as e:

        log("")
        log(
            "=================================================="
        )

        log(
            "ERROR DATABASE"
        )

        log(
            "=================================================="
        )

        log("")

        log(
            str(e)
        )

        return 1


    # =========================================================
    # ERROR UMUM
    # =========================================================

    except Exception as e:

        log("")
        log(
            "=================================================="
        )

        log(
            "ERROR TERJADI"
        )

        log(
            "=================================================="
        )

        log("")

        log(
            str(e)
        )

        return 1


    # =========================================================
    # MENUTUP DATABASE
    # =========================================================

    finally:

        if cursor:

            cursor.close()

        if conn:

            conn.close()


# =========================================================
# PROGRAM UTAMA
# =========================================================

if __name__ == "__main__":

    exit_code = main()

    sys.exit(exit_code)