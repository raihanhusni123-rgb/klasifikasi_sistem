import sys
import json
import joblib
import numpy as np
import os


# ==========================================
# Lokasi model
# ==========================================

BASE_DIR = os.path.dirname(
    os.path.dirname(
        os.path.abspath(__file__)
    )
)

MODEL_FILE = os.path.join(
    BASE_DIR,
    "model",
    "random_forest_model.pkl"
)


# ==========================================
# Fitur
# ==========================================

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


def main():

    try:

        # ==========================================
        # Membaca data dari PHP
        # ==========================================

        data = json.loads(
            sys.stdin.read()
        )


        # ==========================================
        # Membentuk data input
        # ==========================================

        X = np.array([[
            int(data["kondisi_driver"]),
            int(data["ketepatan_waktu"]),
            int(data["sikap_driver"]),
            int(data["kenyamanan_berkendara"]),
            int(data["komunikasi"]),
            int(data["harga"]),
            int(data["keamanan_berkendara"]),
            int(data["aturan_berkendara"]),
            int(data["kondisi_kendaraan"])
        ]])


        # ==========================================
        # Memanggil model yang sudah dilatih
        # ==========================================

        model = joblib.load(
            MODEL_FILE
        )


        # ==========================================
        # Melakukan prediksi
        # ==========================================

        prediction = model.predict(X)[0]


        # ==========================================
        # Menghitung confidence
        # ==========================================

        probabilities = model.predict_proba(X)[0]

        class_index = list(
            model.classes_
        ).index(prediction)

        confidence = (
            probabilities[class_index] * 100
        )


        # ==========================================
        # Mengirim hasil ke PHP
        # ==========================================

        result = {

            "status": "success",

            "hasil_klasifikasi": str(
                prediction
            ),

            "confidence": round(
                float(confidence),
                2
            )
        }


        print(
            json.dumps(result)
        )


    except Exception as e:

        result = {

            "status": "error",

            "message": str(e)

        }

        print(
            json.dumps(result)
        )


if __name__ == "__main__":
    main()