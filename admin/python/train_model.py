import mysql.connector
import numpy as np
import os
import json
import joblib

from collections import Counter
from sklearn.ensemble import RandomForestClassifier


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
# LOKASI FILE MODEL DAN DATA TESTING
# =========================================================

BASE_DIR = os.path.dirname(
    os.path.abspath(__file__)
)

MODEL_FILE = os.path.join(
    BASE_DIR,
    "random_forest_model.pkl"
)

TEST_IDS_FILE = os.path.join(
    BASE_DIR,
    "test_ids.json"
)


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
# KONFIGURASI TRAINING
# =========================================================

TOTAL_DATA = 500
TRAINING_DATA = 400
TESTING_DATA = 100

TOTAL_TREES = 100

RANDOM_STATE = 42

CRITERION = "gini"

BOOTSTRAP = True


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
# MEMBACA DATASET
# =========================================================

def get_dataset(cursor):

    cursor.execute("""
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
        WHERE label IS NOT NULL
        AND label != ''
        ORDER BY id ASC
    """)

    return cursor.fetchall()


# =========================================================
# VALIDASI DATASET
# =========================================================

def validate_dataset(rows):

    if len(rows) < TOTAL_DATA:

        log("")
        log("==================================================")
        log("ERROR DATASET")
        log("==================================================")

        log(
            f"Data yang tersedia : {len(rows)}"
        )

        log(
            f"Data yang dibutuhkan: {TOTAL_DATA}"
        )

        log("")
        log(
            "Proses training dibatalkan."
        )

        return False

    return True


# =========================================================
# MEMBENTUK DATA X, Y, ID DAN NAMA
# =========================================================

def prepare_dataset(rows):

    X = []
    y = []

    ids = []
    driver_names = []

    for row in rows:

        X.append([
            int(row[feature])
            for feature in FEATURES
        ])

        y.append(
            row["label"]
        )

        ids.append(
            row["id"]
        )

        driver_names.append(
            row["nama_driver"]
        )

    X = np.array(X)

    y = np.array(y)

    return (
        X,
        y,
        ids,
        driver_names
    )


# =========================================================
# MEMBACA ID DATA TESTING
# =========================================================

def load_test_ids():

    if not os.path.exists(TEST_IDS_FILE):

        log("")
        log("==================================================")
        log("ERROR DATA TESTING")
        log("==================================================")

        log(
            "File test_ids.json tidak ditemukan."
        )

        log(
            "Silakan upload dataset terlebih dahulu."
        )

        return None

    try:

        with open(
            TEST_IDS_FILE,
            "r",
            encoding="utf-8"
        ) as file:

            information = json.load(file)


        # -------------------------------------------------
        # VALIDASI ISI FILE
        # -------------------------------------------------

        if "test_ids" not in information:

            log("")
            log(
                "ERROR: test_ids.json tidak memiliki test_ids."
            )

            return None


        test_ids = [
            int(row_id)
            for row_id in information["test_ids"]
        ]


        return test_ids


    except Exception as e:

        log("")
        log("==================================================")
        log("ERROR MEMBACA DATA TESTING")
        log("==================================================")

        log(
            f"Gagal membaca test_ids.json: {e}"
        )

        return None


# =========================================================
# VALIDASI ID DATA TESTING
# =========================================================

def validate_test_ids(
    test_ids,
    dataset_ids
):

    # -----------------------------------------------------
    # VALIDASI JUMLAH
    # -----------------------------------------------------

    if len(test_ids) != TESTING_DATA:

        log("")
        log("ERROR:")

        log(
            f"Jumlah ID testing : {len(test_ids)}"
        )

        log(
            f"Seharusnya        : {TESTING_DATA}"
        )

        return False


    # -----------------------------------------------------
    # VALIDASI DUPLIKAT
    # -----------------------------------------------------

    if len(set(test_ids)) != TESTING_DATA:

        log("")
        log("ERROR:")

        log(
            "Terdapat ID testing yang duplikat."
        )

        return False


    # -----------------------------------------------------
    # VALIDASI ID ADA DI DATASET
    # -----------------------------------------------------

    dataset_id_set = set(
        int(row_id)
        for row_id in dataset_ids
    )

    invalid_ids = [
        row_id
        for row_id in test_ids
        if row_id not in dataset_id_set
    ]


    if invalid_ids:

        log("")
        log("ERROR:")

        log(
            "Terdapat ID testing yang tidak ditemukan"
        )

        log(
            f"Jumlah ID tidak valid: {len(invalid_ids)}"
        )

        return False


    return True


# =========================================================
# MEMISAHKAN DATA TRAINING DAN TESTING
# =========================================================

def split_dataset(
    X,
    y,
    ids,
    driver_names,
    test_ids
):

    test_id_set = set(
        int(row_id)
        for row_id in test_ids
    )


    X_train = []
    y_train = []

    X_test = []
    y_test = []

    id_train = []
    id_test = []

    name_train = []
    name_test = []


    for index, row_id in enumerate(ids):

        features = X[index]

        label = y[index]

        name = driver_names[index]


        if int(row_id) in test_id_set:

            # ---------------------------------------------
            # DATA TESTING
            # ---------------------------------------------

            X_test.append(
                features
            )

            y_test.append(
                label
            )

            id_test.append(
                row_id
            )

            name_test.append(
                name
            )


        else:

            # ---------------------------------------------
            # DATA TRAINING
            # ---------------------------------------------

            X_train.append(
                features
            )

            y_train.append(
                label
            )

            id_train.append(
                row_id
            )

            name_train.append(
                name
            )


    # -----------------------------------------------------
    # KONVERSI KE NUMPY ARRAY
    # -----------------------------------------------------

    X_train = np.array(
        X_train
    )

    y_train = np.array(
        y_train
    )

    X_test = np.array(
        X_test
    )

    y_test = np.array(
        y_test
    )


    return (
        X_train,
        X_test,
        y_train,
        y_test,
        id_train,
        id_test,
        name_train,
        name_test
    )


# =========================================================
# MAIN
# =========================================================

def main():

    conn = None
    cursor = None

    try:

        # =================================================
        # HEADER
        # =================================================

        log("==================================================")
        log("       RANDOM FOREST - PELATIHAN MODEL")
        log("==================================================")

        log("")

        log("Konfigurasi penelitian:")

        log(
            f"  Total dataset : {TOTAL_DATA} data"
        )

        log(
            f"  Data training : {TRAINING_DATA} data"
        )

        log(
            f"  Data testing  : {TESTING_DATA} data"
        )

        log(
            f"  Jumlah fitur  : {len(FEATURES)}"
        )

        log(
            f"  Jumlah pohon  : {TOTAL_TREES}"
        )

        log(
            f"  Criterion     : {CRITERION}"
        )

        log(
            f"  Bootstrap     : {BOOTSTRAP}"
        )

        log(
            f"  Random State  : {RANDOM_STATE}"
        )


        # =================================================
        # 1. KONEKSI DATABASE
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[1] MENGHUBUNGKAN DATABASE")
        log("--------------------------------------------------")

        log(
            "Menghubungkan ke database..."
        )

        conn = connect_db()

        cursor = conn.cursor(
            dictionary=True
        )

        log(
            "[OK] Database berhasil terhubung"
        )


        # =================================================
        # 2. MEMBACA DATASET
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[2] MEMBACA DATASET")
        log("--------------------------------------------------")

        log(
            "Tabel : tbl_kuesioner"
        )

        rows = get_dataset(
            cursor
        )

        total_data = len(
            rows
        )

        log(
            f"Total data ditemukan : {total_data}"
        )


        # =================================================
        # VALIDASI DATASET
        # =================================================

        if not validate_dataset(
            rows
        ):

            return 1


        # =================================================
        # MENGGUNAKAN 500 DATA
        # =================================================

        rows = rows[
            :TOTAL_DATA
        ]

        log(
            f"[OK] {TOTAL_DATA} data digunakan."
        )


        # =================================================
        # 3. MENYIAPKAN DATA X DAN Y
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[3] MENYIAPKAN DATASET")
        log("--------------------------------------------------")

        (
            X,
            y,
            ids,
            driver_names
        ) = prepare_dataset(
            rows
        )


        log(
            f"Jumlah data : {X.shape[0]}"
        )

        log(
            f"Jumlah fitur: {X.shape[1]}"
        )

        log(
            "Data X dan Y berhasil disiapkan."
        )


        # =================================================
        # 4. FITUR YANG DIGUNAKAN
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[4] FITUR YANG DIGUNAKAN")
        log("--------------------------------------------------")

        for index, feature in enumerate(
            FEATURES,
            start=1
        ):

            log(
                f"{index:02d}. {feature}"
            )


        # =================================================
        # 5. DISTRIBUSI LABEL
        # =================================================

        label_counter = Counter(
            y
        )

        log("")
        log("--------------------------------------------------")
        log("[5] DISTRIBUSI LABEL")
        log("--------------------------------------------------")

        for label in LABELS:

            jumlah = label_counter.get(
                label,
                0
            )

            log(
                f"{label:<15} : {jumlah} data"
            )


        # =================================================
        # VALIDASI LABEL
        # =================================================

        if len(label_counter) < 2:

            log("")
            log("ERROR:")

            log(
                "Minimal terdapat 2 jenis label."
            )

            return 1


        # =================================================
        # 6. MEMBACA PEMBAGIAN DATASET
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[6] MEMBACA PEMBAGIAN DATASET")
        log("--------------------------------------------------")

        log(
            "Membaca test_ids.json..."
        )

        test_ids = load_test_ids()


        if test_ids is None:

            return 1


        # =================================================
        # VALIDASI TEST IDS
        # =================================================

        if not validate_test_ids(
            test_ids,
            ids
        ):

            return 1


        log(
            f"[OK] {len(test_ids)} ID data testing ditemukan."
        )


        # =================================================
        # MENAMPILKAN INFORMASI PEMBAGIAN
        # =================================================

        log("")

        log(
            f"Total dataset : {TOTAL_DATA} data"
        )

        log(
            f"Data training : {TRAINING_DATA} data"
        )

        log(
            f"Data testing  : {TESTING_DATA} data"
        )

        log(
            "Rasio         : 80% : 20%"
        )

        log(
            "Pembagian     : Berdasarkan ID"
        )

        log(
            "Random State  : 42"
        )


        # =================================================
        # MEMISAHKAN DATA
        # =================================================

        (
            X_train,
            X_test,
            y_train,
            y_test,
            id_train,
            id_test,
            name_train,
            name_test
        ) = split_dataset(

            X,
            y,
            ids,
            driver_names,
            test_ids
        )


        # =================================================
        # VALIDASI HASIL PEMBAGIAN
        # =================================================

        if len(X_train) != TRAINING_DATA:

            log("")
            log("ERROR:")

            log(
                f"Jumlah data training: {len(X_train)}"
            )

            log(
                f"Seharusnya: {TRAINING_DATA}"
            )

            return 1


        if len(X_test) != TESTING_DATA:

            log("")
            log("ERROR:")

            log(
                f"Jumlah data testing: {len(X_test)}"
            )

            log(
                f"Seharusnya: {TESTING_DATA}"
            )

            return 1


        # =================================================
        # VALIDASI TIDAK ADA ID YANG TUMPANG TINDIH
        # =================================================

        train_id_set = set(
            int(row_id)
            for row_id in id_train
        )

        test_id_set = set(
            int(row_id)
            for row_id in id_test
        )


        if train_id_set.intersection(
            test_id_set
        ):

            log("")
            log("ERROR:")

            log(
                "Terdapat ID yang masuk ke data training "
                "dan testing."
            )

            return 1


        # =================================================
        # INFORMASI PEMBAGIAN
        # =================================================

        log("")

        log(
            "[OK] Pembagian dataset berhasil."
        )

        log(
            f"Data training : {len(X_train)} data"
        )

        log(
            f"Data testing  : {len(X_test)} data"
        )

        log(
            "Data testing tidak digunakan dalam training."
        )


        # =================================================
        # 7. KONFIGURASI RANDOM FOREST
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[7] KONFIGURASI RANDOM FOREST")
        log("--------------------------------------------------")

        log(
            f"n_estimators : {TOTAL_TREES}"
        )

        log(
            f"criterion    : {CRITERION}"
        )

        log(
            f"bootstrap    : {BOOTSTRAP}"
        )

        log(
            f"random_state : {RANDOM_STATE}"
        )

        log(
            "warm_start   : True"
        )


        # =================================================
        # MEMBUAT MODEL
        # =================================================

        model = RandomForestClassifier(

            n_estimators=1,

            criterion=CRITERION,

            random_state=RANDOM_STATE,

            bootstrap=BOOTSTRAP,

            warm_start=True
        )


        # =================================================
        # 8. PROSES PELATIHAN
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[8] PROSES PELATIHAN RANDOM FOREST")
        log("--------------------------------------------------")

        log("")

        log(
            "Data yang digunakan:"
        )

        log(
            "400 data training"
        )

        log(
            "9 fitur"
        )

        log(
            "3 kelas"
        )

        log(
            "100 Decision Tree"
        )

        log("")

        log(
            "Mulai membangun Random Forest..."
        )

        log("")


        # =================================================
        # MEMBANGUN TREE SECARA BERTAHAP
        # =================================================

        for tree_count in range(
            1,
            TOTAL_TREES + 1
        ):

            model.n_estimators = (
                tree_count
            )

            model.fit(
                X_train,
                y_train
            )


            progress = (
                tree_count /
                TOTAL_TREES
            ) * 100


            log(
                f"Tree {tree_count:03d}/{TOTAL_TREES} "
                f"| Progress: {progress:6.2f}%"
            )


        # =================================================
        # VALIDASI MODEL
        # =================================================

        if len(
            model.estimators_
        ) != TOTAL_TREES:

            log("")
            log(
                "ERROR: Jumlah Decision Tree tidak sesuai."
            )

            return 1


        log("")

        log(
            "[OK] 100 Decision Tree berhasil dibangun."
        )

        log(
            "[OK] Pelatihan Random Forest selesai."
        )


        # =================================================
        # 9. INFORMASI MODEL
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[9] INFORMASI MODEL")
        log("--------------------------------------------------")

        log(
            f"Jumlah pohon  : "
            f"{len(model.estimators_)}"
        )

        log(
            f"Jumlah fitur  : "
            f"{len(FEATURES)}"
        )

        log(
            f"Data training : "
            f"{len(X_train)}"
        )

        log(
            f"Data testing  : "
            f"{len(X_test)}"
        )

        log("")

        log(
            "Catatan:"
        )

        log(
            "100 data testing TIDAK diprediksi."
        )

        log(
            "Data testing hanya disimpan berdasarkan ID."
        )

        log(
            "Evaluasi dilakukan oleh evaluate_model.py."
        )


        # =================================================
        # 10. MENYIMPAN MODEL
        # =================================================

        log("")
        log("--------------------------------------------------")
        log("[10] MENYIMPAN MODEL")
        log("--------------------------------------------------")

        log(
            "Menyimpan random_forest_model.pkl..."
        )


        joblib.dump(
            model,
            MODEL_FILE
        )


        # =================================================
        # VALIDASI FILE MODEL
        # =================================================

        if not os.path.exists(
            MODEL_FILE
        ):

            log("")
            log(
                "ERROR: File model tidak berhasil dibuat."
            )

            return 1


        log(
            "[OK] Model berhasil disimpan."
        )

        log(
            "File model:"
        )

        log(
            MODEL_FILE
        )


        # =================================================
        # 11. TRAINING SELESAI
        # =================================================

        log("")
        log("==================================================")
        log("          PELATIHAN RANDOM FOREST SELESAI")
        log("==================================================")

        log("")

        log(
            "RINGKASAN TRAINING"
        )

        log(
            f"  Total dataset     : {TOTAL_DATA} data"
        )

        log(
            f"  Data training     : {TRAINING_DATA} data"
        )

        log(
            f"  Data testing      : {TESTING_DATA} data"
        )

        log(
            f"  Jumlah fitur      : {len(FEATURES)}"
        )

        log(
            f"  Jumlah pohon      : {TOTAL_TREES}"
        )

        log(
            f"  Criterion         : {CRITERION}"
        )

        log(
            f"  Bootstrap         : {BOOTSTRAP}"
        )

        log(
            f"  Random State      : {RANDOM_STATE}"
        )

        log(
            "  Model             : random_forest_model.pkl"
        )

        log(
            "  Data testing ID   : test_ids.json"
        )

        log("")

        log(
            "Progress training  : 100%"
        )

        log("")

        log(
            "Evaluasi BELUM dilakukan."
        )

        log(
            "Tidak ada prediksi terhadap 100 data testing."
        )

        log(
            "100 data testing disimpan untuk proses evaluasi."
        )

        log("")

        log(
            "=================================================="
        )


        # =================================================
        # BERHASIL
        # =================================================

        return 0


    # =====================================================
    # ERROR DATABASE
    # =====================================================

    except mysql.connector.Error as e:

        log("")

        log("==================================================")
        log("ERROR DATABASE")
        log("==================================================")

        log(
            str(e)
        )

        return 1


    # =====================================================
    # ERROR UMUM
    # =====================================================

    except Exception as e:

        log("")

        log("==================================================")
        log("ERROR TERJADI")
        log("==================================================")

        log(
            str(e)
        )

        return 1


    # =====================================================
    # MENUTUP DATABASE
    # =====================================================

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

    raise SystemExit(
        exit_code
    )