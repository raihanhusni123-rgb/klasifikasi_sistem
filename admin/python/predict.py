import sys
import json
import joblib
import numpy as np


MODEL_FILE = "../model/random_forest_model.pkl"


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
        # Membaca 9 nilai dari PHP
        # ==========================================

        data = json.loads(sys.stdin.read())

        # ==========================================
        # Membuat data input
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
        # Memanggil model yang sudah disimpan
        # ==========================================

        model = joblib.load(MODEL_FILE)

        # ==========================================
        # Prediksi
        # ==========================================

        prediction = model.predict(X)[0]

        # ==========================================
        # Confidence
        # ==========================================

        probabilities = model.predict_proba(X)[0]

        class_index = list(model.classes_).index(
            prediction
        )

        confidence = probabilities[class_index] * 100

        # ==========================================
        # Voting setiap pohon
        # ==========================================

        tree_votes = []

        for tree in model.estimators_:

            vote = tree.predict(X)[0]

            tree_votes.append(vote)

        # Hitung jumlah voting
        from collections import Counter

        vote_counter = Counter(tree_votes)

        # ==========================================
        # Hasil
        # ==========================================

        result = {
            "status": "success",
            "hasil_klasifikasi": str(prediction),
            "confidence": round(float(confidence), 2),
            "voting": {
                "Baik": vote_counter.get("Baik", 0),
                "Cukup Baik": vote_counter.get("Cukup Baik", 0),
                "Kurang Baik": vote_counter.get("Kurang Baik", 0)
            }
        }

        print(json.dumps(result))

    except Exception as e:

        result = {
            "status": "error",
            "message": str(e)
        }

        print(json.dumps(result))


if __name__ == "__main__":
    main()