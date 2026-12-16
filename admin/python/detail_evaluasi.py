import mysql.connector
import os
import json
import joblib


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

MODEL_FILE = os.path.join(
    BASE_DIR,
    "random_forest_model.pkl"
)

EVALUATION_LOG_FILE = os.path.join(
    os.path.dirname(BASE_DIR),
    "evaluation_log.txt"
)


# =========================================================
# KONFIGURASI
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

LABELS = [
    "Baik",
    "Cukup Baik",
    "Kurang Baik"
]


# =========================================================
# KONEKSI DATABASE
# =========================================================

def connect_db():

    return mysql.connector.connect(
        **DB_CONFIG
    )


# =========================================================
# MENGAMBIL EVALUASI TERAKHIR
# =========================================================

def get_evaluation(cursor):

    query = """
        SELECT
            id,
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
        FROM tbl_evaluasi_model
        ORDER BY id DESC
        LIMIT 1
    """

    cursor.execute(query)

    return cursor.fetchone()


# =========================================================
# MENGAMBIL DATA PREDIKSI
# =========================================================

def get_testing_results(cursor):

    query = """
        SELECT
            k.id,
            k.nama_driver,
            k.kondisi_driver,
            k.ketepatan_waktu,
            k.sikap_driver,
            k.kenyamanan_berkendara,
            k.komunikasi,
            k.harga,
            k.keamanan_berkendara,
            k.aturan_berkendara,
            k.kondisi_kendaraan,
            k.label AS ground_truth,
            h.hasil_klasifikasi AS prediksi,
            h.confidence
        FROM tbl_hasil_klasifikasi h

        INNER JOIN tbl_kuesioner k
            ON k.id = h.kuesioner_id

        ORDER BY k.id ASC
    """

    cursor.execute(query)

    return cursor.fetchall()


# =========================================================
# MENGAMBIL INFORMASI MODEL
# =========================================================

def get_model_information():

    information = {
        "model_file": "random_forest_model.pkl",
        "n_estimators": 0,
        "n_features": len(FEATURES),
        "features": FEATURES,
        "classes": LABELS
    }

    if not os.path.exists(MODEL_FILE):
        return information

    try:

        model = joblib.load(
            MODEL_FILE
        )

        information["n_estimators"] = int(
            len(model.estimators_)
        )

        information["classes"] = [
            str(value)
            for value in model.classes_
        ]

        information["n_features"] = int(
            model.n_features_in_
        )

    except Exception:
        pass

    return information

# =========================================================
# MENGAMBIL OUTPUT PENGUJIAN
# =========================================================

def get_terminal_output():

    if not os.path.exists(EVALUATION_LOG_FILE):
        return "Belum terdapat output pengujian model."

    try:

        with open(
            EVALUATION_LOG_FILE,
            "r",
            encoding="utf-8"
        ) as file:

            content = file.read()

        if not content.strip():
            return "Output pengujian masih kosong."

        return content

    except Exception as error:

        return (
            "Gagal membaca output pengujian: "
            + str(error)
        )

# =========================================================
# MAIN
# =========================================================

def main():

    conn = None
    cursor = None

    try:

        conn = connect_db()

        cursor = conn.cursor(
            dictionary=True
        )


        # -------------------------------------------------
        # EVALUASI TERAKHIR
        # -------------------------------------------------

        evaluation = get_evaluation(
            cursor
        )

        if not evaluation:

            print(
                json.dumps({
                    "status": False,
                    "message": (
                        "Belum terdapat hasil "
                        "evaluasi model."
                    )
                },
                ensure_ascii=False)
            )

            return 1


        # -------------------------------------------------
        # DATA HASIL PREDIKSI
        # -------------------------------------------------

        testing_results = get_testing_results(
            cursor
        )


        # -------------------------------------------------
        # MODEL
        # -------------------------------------------------

        model_information = (
            get_model_information()
        )

        terminal_output = get_terminal_output()


        # -------------------------------------------------
        # HASIL
        # -------------------------------------------------

        result = {

        "status": True,

        "message": (
            "Detail evaluasi berhasil "
            "diambil."
        ),

        "model": model_information,

        "evaluation": {

            "id": int(
                evaluation["id"]
            ),

            "accuracy": float(
                evaluation["accuracy"]
            ),

            "precision": float(
                evaluation["precision_score"]
            ),

            "recall": float(
                evaluation["recall_score"]
            ),

            "f1_score": float(
                evaluation["f1_score"]
            ),

            "train_data": int(
                evaluation["train_data"]
            ),

            "test_data": int(
                evaluation["test_data"]
            ),

            "true_positive": int(
                evaluation["true_positive"]
            ),

            "true_negative": int(
                evaluation["true_negative"]
            ),

            "false_positive": int(
                evaluation["false_positive"]
            ),

            "false_negative": int(
                evaluation["false_negative"]
            )

        },

        "terminal_output": terminal_output,

        "testing_results": []

    }


        # -------------------------------------------------
        # DETAIL DATA TESTING
        # -------------------------------------------------

        for row in testing_results:

            detail = {

                "id": int(
                    row["id"]
                ),

                "nama_driver": str(
                    row["nama_driver"]
                ),

                "features": {

                    feature: int(
                        row[feature]
                    )

                    for feature in FEATURES

                },

                "ground_truth": str(
                    row["ground_truth"]
                ),

                "prediksi": str(
                    row["prediksi"]
                ),

                "confidence": float(
                    row["confidence"]
                ),

                "benar": (
                    str(row["ground_truth"])
                    ==
                    str(row["prediksi"])
                )

            }

            result[
                "testing_results"
            ].append(
                detail
            )


        # -------------------------------------------------
        # OUTPUT JSON
        # -------------------------------------------------

        print(
            json.dumps(
                result,
                ensure_ascii=False
            )
        )

        return 0


    except mysql.connector.Error as error:

        print(
            json.dumps({

                "status": False,

                "message": (
                    "Terjadi kesalahan "
                    "database."
                ),

                "error": str(error)

            },
            ensure_ascii=False)
        )

        return 1


    except Exception as error:

        print(
            json.dumps({

                "status": False,

                "message": (
                    "Terjadi kesalahan "
                    "saat mengambil "
                    "detail evaluasi."
                ),

                "error": str(error)

            },
            ensure_ascii=False)
        )

        return 1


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