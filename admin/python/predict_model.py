
import sys
import json
import joblib
import numpy as np
import os
import traceback

# ==========================================
# LOKASI MODEL
# ==========================================

BASE_DIR = os.path.dirname(
    os.path.dirname(os.path.abspath(__file__))
)

MODEL_FILE = os.path.join(
    BASE_DIR,
    "model",
    "random_forest_model.pkl"
)

# ==========================================
# NAMA FITUR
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

        # 1. Membaca JSON dari PHP
        raw_data = sys.stdin.read()

        data = json.loads(raw_data)

        # 2. Memeriksa kelengkapan data
        for feature in FEATURES:
            if feature not in data:
                raise ValueError(
                    f"Data {feature} tidak ditemukan"
                )

        # 3. Membentuk data input
        X = np.array(
            [[int(data[f]) for f in FEATURES]],
            dtype=int
        )

        # 4. Memeriksa keberadaan model
        if not os.path.exists(MODEL_FILE):
            raise FileNotFoundError(
                f"File model tidak ditemukan: {MODEL_FILE}"
            )

        # 5. Memuat model Random Forest
        model = joblib.load(MODEL_FILE)

        # 6. Melakukan prediksi
        prediction = model.predict(X)[0]

        # 7. Menghitung confidence
        probabilities = model.predict_proba(X)[0]

        class_index = list(model.classes_).index(
            prediction
        )

        confidence = float(
            probabilities[class_index] * 100
        )

        # 8. Menyiapkan hasil
        result = {
            "status": "success",
            "hasil_klasifikasi": str(prediction),
            "confidence": round(confidence, 2)
        }

        print(json.dumps(result))

    except Exception as e:

        result = {
            "status": "error",
            "message": str(e),
            "detail": traceback.format_exc()
        }

        print(json.dumps(result))


if __name__ == "__main__":
    main()
