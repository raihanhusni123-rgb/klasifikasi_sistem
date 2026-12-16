import mysql.connector
import numpy as np

from collections import Counter
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import (
    accuracy_score,
    precision_score,
    recall_score,
    f1_score,
    confusion_matrix,
    classification_report
)

import matplotlib.pyplot as plt
import seaborn as sns


DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "db_ojek_random_forest"
}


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


def log(message=""):
    print(message, flush=True)


def connect_db():
    return mysql.connector.connect(**DB_CONFIG)


def main():
    conn = None
    cursor = None

    try:
        log("==================================================")
        log("PROSES RANDOM FOREST DIMULAI")
        log("==================================================")

        log("[1] Menghubungkan ke database...")
        conn = connect_db()
        cursor = conn.cursor(dictionary=True)
        log("    Berhasil terhubung ke database.")

        log("")
        log("[2] Membaca dataset dari tabel tbl_kuesioner...")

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

        rows = cursor.fetchall()

        if len(rows) < 10:
            log("    Dataset minimal 10 data untuk proses klasifikasi.")
            return

        log(f"    Total dataset ditemukan: {len(rows)} data")

        X = []
        y = []
        ids = []
        driver_names = []

        for row in rows:
            X.append([int(row[col]) for col in FEATURES])
            y.append(row["label"])
            ids.append(row["id"])
            driver_names.append(row["nama_driver"])

        X = np.array(X)
        y = np.array(y)

        label_counter = Counter(y)

        log("")
        log("[3] Mengecek distribusi label dataset...")
        for label in LABELS:
            log(f"    {label}: {label_counter.get(label, 0)} data")

        log("")
        log("[4] Fitur yang digunakan dalam model:")
        for index, feature in enumerate(FEATURES, start=1):
            log(f"    {index}. {feature}")

        min_label_count = min(label_counter.values())

        if len(label_counter) < 2:
            log("")
            log("    ERROR: Dataset minimal harus memiliki 2 jenis label berbeda.")
            return

        test_size = 0.2
        use_stratify = min_label_count >= 2

        log("")
        log("[5] Membagi data menjadi data training dan data testing...")
        log(f"    Test size: {int(test_size * 100)}%")

        if use_stratify:
            log("    Stratify: Aktif, agar pembagian label tetap seimbang.")
            stratify_value = y
        else:
            log("    Stratify: Tidak aktif karena ada label dengan data terlalu sedikit.")
            stratify_value = None

        X_train, X_test, y_train, y_test = train_test_split(
            X,
            y,
            test_size=test_size,
            random_state=42,
            stratify=stratify_value
        )

        log(f"    Data training: {len(X_train)} data")
        log(f"    Data testing : {len(X_test)} data")

        log("")
        log("[6] Membuat model Random Forest...")
        log("    n_estimators : 100 pohon keputusan")
        log("    criterion    : gini")
        log("    random_state : 42")
        log("    bootstrap    : aktif")
        log("    feature acak : aktif pada setiap split pohon")

        model = RandomForestClassifier(
            n_estimators=100,
            criterion="gini",
            random_state=42,
            bootstrap=True
        )

        log("")
        log("[7] Melatih model dengan data training...")
        model.fit(X_train, y_train)
        log("    Training selesai.")

        log("")
        log("[8] Ringkasan 10 pohon pertama dari total 100 pohon:")

        for i, tree in enumerate(model.estimators_[:10], start=1):
            used_features = set()

            for feature_index in tree.tree_.feature:
                if feature_index >= 0 and feature_index < len(FEATURES):
                    used_features.add(FEATURES[feature_index])

            log(f"    TREE {i}")
            log(f"      Depth       : {tree.tree_.max_depth}")
            log(f"      Node        : {tree.tree_.node_count}")
            log(f"      Fitur aktif : {', '.join(sorted(used_features)) if used_features else '-'}")

            log("")
            log("[9] Menguji model menggunakan data testing...")

            # Prediksi data testing
            y_pred = model.predict(X_test)

            # ==============================
            # PERHITUNGAN EVALUASI
            # ==============================

            accuracy = round(
                accuracy_score(y_test, y_pred) * 100,
                2
            )

            precision = round(
                precision_score(
                    y_test,
                    y_pred,
                    labels=LABELS,
                    average="weighted",
                    zero_division=0
                ) * 100,
                2
            )

            recall = round(
                recall_score(
                    y_test,
                    y_pred,
                    labels=LABELS,
                    average="weighted",
                    zero_division=0
                ) * 100,
                2
            )
            f1 = round(
                f1_score(
                    y_test,
                    y_pred,
                    labels=LABELS,
                    average="weighted",
                    zero_division=0
                ) * 100,
                2
            )

            # ==============================
            # MENAMPILKAN HASIL
            # ==============================

            log(f"    Accuracy : {accuracy}%")
            log(f"    Precision: {precision}%")
            log(f"    Recall   : {recall}%")
            log(f"    F1-Score  : {f1}%")

            # ==========================================
            # EVALUASI PER KELAS
            # ==========================================

            precision_per_class = precision_score(
                y_test,
                y_pred,
                labels=LABELS,
                average=None,
                zero_division=0
            )

            recall_per_class = recall_score(
                y_test,
                y_pred,
                labels=LABELS,
                average=None,
                zero_division=0
            )

            f1_per_class = f1_score(
                y_test,
                y_pred,
                labels=LABELS,
                average=None,
                zero_division=0
            )

            log("")
            log("==============================================================")
            log("                 EVALUASI PER KELAS")
            log("==============================================================")
            log(f"{'Kelas':<20}{'Precision':>12}{'Recall':>12}{'F1-Score':>12}")
            log("--------------------------------------------------------------")

            for i, label in enumerate(LABELS):
                log(
                    f"{label:<20}"
                    f"{precision_per_class[i] * 100:>11.2f}%"
                    f"{recall_per_class[i] * 100:>11.2f}%"
                    f"{f1_per_class[i] * 100:>11.2f}%"
                )

            log("==============================================================")

            # ==============================
            # CONFUSION MATRIX
            # ==============================

            cm = confusion_matrix(
                y_test,
                y_pred,
                labels=LABELS
            )

            log("")
            log("[10] Confusion Matrix 3 Kelas")
            log("      Label urutan: Baik | Cukup Baik | Kurang Baik")

            for idx, row in enumerate(cm):
                log(f"      Aktual {LABELS[idx]}: {row.tolist()}")

            # ==============================
            # GRAFIK EVALUASI
            # ==============================

            metrics = [
                "Accuracy",
                "Precision",
                "Recall",
                "F1-Score"
            ]

            values = [
                accuracy,
                precision,
                recall,
                f1
            ]

            plt.figure(figsize=(8, 5))

            bars = plt.bar(
                metrics,
                values
            )

            plt.title("Hasil Evaluasi Model Random Forest")
            plt.xlabel("Metrik Evaluasi")
            plt.ylabel("Nilai (%)")
            plt.ylim(0, 100)

            # Menampilkan nilai di atas batang
            for bar, value in zip(bars, values):
                plt.text(
                    bar.get_x() + bar.get_width() / 2,
                    value + 1,
                    f"{value}%",
                    ha="center",
                    va="bottom"
                )

            plt.tight_layout()
            plt.show()

            # ==============================
            # GRAFIK CONFUSION MATRIX
            # ==============================

            plt.figure(figsize=(7, 6))

            sns.heatmap(
                cm,
                annot=True,
                fmt="d",
                cmap="Blues",
                xticklabels=LABELS,
                yticklabels=LABELS
            )

            plt.title("Confusion Matrix Random Forest")
            plt.xlabel("Prediksi")
            plt.ylabel("Aktual")

            plt.tight_layout()
            plt.show()

        log("")
        log("[10] Confusion Matrix 3 Kelas")
        log("      Label urutan: Baik | Cukup Baik | Kurang Baik")
        for idx, row in enumerate(cm):
            log(f"      Aktual {LABELS[idx]}: {row.tolist()}")

        log("")
        log("[11] Membersihkan hasil klasifikasi lama...")
        cursor.execute("DELETE FROM tbl_hasil_klasifikasi")
        log("     Hasil lama berhasil dihapus.")

        log("")
        log("[12] Melakukan prediksi seluruh dataset...")
        predictions = model.predict(X)
        probabilities = model.predict_proba(X)
        model_classes = list(model.classes_)

        log("     Menampilkan voting 10 data pertama:")

        for i, row_id in enumerate(ids):
            predicted_label = predictions[i]
            class_index = model_classes.index(predicted_label)
            confidence = round(probabilities[i][class_index] * 100, 2)

            tree_votes = []

            for tree in model.estimators_:
                vote_index = int(tree.predict([X[i]])[0])
                vote_label = model.classes_[vote_index]
                tree_votes.append(vote_label)

            vote_counter = Counter(tree_votes)

            if i < 10:
                log("")
                log(f"     Driver ID {row_id} - {driver_names[i]}")
                log(f"       Nilai fitur : {X[i].tolist()}")
                log(f"       Voting pohon:")
                for label in LABELS:
                    log(f"         {label}: {vote_counter.get(label, 0)} pohon")
                log(f"       Hasil akhir : {predicted_label}")
                log(f"       Confidence  : {confidence}%")

            cursor.execute("""
                INSERT INTO tbl_hasil_klasifikasi
                (
                    kuesioner_id,
                    hasil_klasifikasi,
                    confidence
                )
                VALUES (%s, %s, %s)
            """, (
                int(row_id),
                predicted_label,
                confidence
            ))

        log("")
        log("[13] Menyimpan evaluasi model ke database...")

        cursor.execute("""
            INSERT INTO tbl_evaluasi_model
            (
                accuracy,
                train_data,
                test_data,
                true_positive,
                true_negative,
                false_positive,
                false_negative
            )
            VALUES (%s, %s, %s, %s, %s, %s, %s)
        """, (
            accuracy,
            len(X_train),
            len(X_test),

            int(cm[0][0]) if cm.shape[0] > 0 else 0,
            int(cm[1][1]) if cm.shape[0] > 1 else 0,
            int(cm[0][1]) if cm.shape[1] > 1 else 0,
            int(cm[1][0]) if cm.shape[0] > 1 else 0
        ))

        conn.commit()

        log("     Evaluasi berhasil disimpan.")
        log("")
        log("==================================================")
        log(f"PROSES SELESAI. ACCURACY: {accuracy}%")
        log("==================================================")

    except Exception as e:
        log("")
        log("ERROR TERJADI:")
        log(str(e))

    finally:
        if cursor:
            cursor.close()

        if conn:
            conn.close()


if __name__ == "__main__":
    main()