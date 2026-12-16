import mysql.connector
import numpy as np
import matplotlib.pyplot as plt

from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split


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
# 9 VARIABEL INPUT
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
# NAMA VARIABEL UNTUK GRAFIK
# =========================================================

FEATURE_NAMES = [
    "Kondisi Driver",
    "Ketepatan Waktu",
    "Sikap Driver",
    "Kenyamanan Berkendara",
    "Komunikasi",
    "Harga",
    "Keamanan Berkendara",
    "Aturan Berkendara",
    "Kondisi Kendaraan"
]


# =========================================================
# KONEKSI DATABASE
# =========================================================

def connect_db():

    return mysql.connector.connect(
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"]
    )


# =========================================================
# MEMBACA DATASET
# =========================================================

def load_dataset():

    conn = None
    cursor = None

    try:

        print("=" * 60)
        print("ANALISIS VARIABEL DOMINAN RANDOM FOREST")
        print("=" * 60)

        print("\n[1] Menghubungkan ke database...")

        conn = connect_db()

        cursor = conn.cursor(dictionary=True)

        print("    Berhasil terhubung.")


        # -------------------------------------------------
        # Ambil data
        # -------------------------------------------------

        print("\n[2] Membaca dataset dari tbl_kuesioner...")

        cursor.execute("""
            SELECT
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
        """)

        rows = cursor.fetchall()


        if len(rows) < 10:

            print(
                "\nERROR: Dataset kurang dari 10 data."
            )

            return None


        print(
            f"    Total dataset: {len(rows)} data"
        )


        # -------------------------------------------------
        # Membentuk X dan Y
        # -------------------------------------------------

        X = []

        y = []


        for row in rows:

            X.append([
                int(row[feature])
                for feature in FEATURES
            ])

            y.append(row["label"])


        X = np.array(X)

        y = np.array(y)


        return X, y


    except mysql.connector.Error as error:

        print("\nERROR DATABASE:")
        print(error)

        return None


    finally:

        if cursor:
            cursor.close()

        if conn:
            conn.close()


# =========================================================
# ANALISIS FEATURE IMPORTANCE
# =========================================================

def analyze_feature_importance(X, y):

    print("\n[3] Membagi dataset...")

    X_train, X_test, y_train, y_test = train_test_split(
        X,
        y,
        test_size=0.2,
        random_state=42,
        stratify=y
    )


    print(
        f"    Data training : {len(X_train)}"
    )

    print(
        f"    Data testing  : {len(X_test)}"
    )


    # -----------------------------------------------------
    # Random Forest
    # -----------------------------------------------------

    print("\n[4] Membuat Random Forest...")

    model = RandomForestClassifier(
        n_estimators=100,
        criterion="gini",
        random_state=42,
        bootstrap=True
    )


    print("\n[5] Melatih Random Forest...")

    model.fit(
        X_train,
        y_train
    )


    print("    Training selesai.")


    # -----------------------------------------------------
    # Feature Importance
    # -----------------------------------------------------

    print("\n[6] Menghitung Feature Importance...")

    importance = model.feature_importances_


    # -----------------------------------------------------
    # Membuat pasangan nama + nilai
    # -----------------------------------------------------

    feature_importance = list(
        zip(
            FEATURE_NAMES,
            importance
        )
    )


    # -----------------------------------------------------
    # Urutkan dari terbesar ke terkecil
    # -----------------------------------------------------

    feature_importance.sort(
        key=lambda x: x[1],
        reverse=True
    )


    # -----------------------------------------------------
    # Tampilkan hasil
    # -----------------------------------------------------

    print("\n")
    print("=" * 60)
    print("HASIL ANALISIS VARIABEL DOMINAN")
    print("=" * 60)

    print(
        f"{'Peringkat':<12}"
        f"{'Variabel':<30}"
        f"{'Importance':>12}"
    )

    print("-" * 60)


    for i, (feature, value) in enumerate(
        feature_importance,
        start=1
    ):

        print(
            f"{i:<12}"
            f"{feature:<30}"
            f"{value:.4f}"
        )


    print("=" * 60)


    return feature_importance


# =========================================================
# MEMBUAT GRAFIK
# =========================================================

def create_chart(feature_importance):

    # -----------------------------------------------------
    # Pisahkan nama dan nilai
    # -----------------------------------------------------

    names = [
        item[0]
        for item in feature_importance
    ]


    values = [
        item[1]
        for item in feature_importance
    ]


    # -----------------------------------------------------
    # Grafik horizontal
    # -----------------------------------------------------

    plt.figure(
        figsize=(11, 7)
    )


    bars = plt.barh(
        names,
        values
    )


    # Variabel paling dominan ditampilkan di atas

    plt.gca().invert_yaxis()


    # -----------------------------------------------------
    # Judul
    # -----------------------------------------------------

    plt.title(
        "Analisis Variabel Dominan Random Forest",
        fontsize=16
    )


    plt.xlabel(
        "Feature Importance"
    )


    plt.ylabel(
        "Variabel"
    )


    # -----------------------------------------------------
    # Grid
    # -----------------------------------------------------

    plt.grid(
        axis="x",
        alpha=0.3
    )


    # -----------------------------------------------------
    # Nilai di ujung batang
    # -----------------------------------------------------

    for bar, value in zip(
        bars,
        values
    ):

        plt.text(
            value,
            bar.get_y()
            + bar.get_height() / 2,

            f" {value:.4f}",

            va="center"
        )


    plt.tight_layout()


    # -----------------------------------------------------
    # Simpan gambar
    # -----------------------------------------------------

    plt.savefig(
        "grafik_variabel_dominan.png",
        dpi=300,
        bbox_inches="tight"
    )


    print("\n[7] Grafik berhasil dibuat.")

    print(
        "    File: grafik_variabel_dominan.png"
    )


    plt.show()


# =========================================================
# PROGRAM UTAMA
# =========================================================

def main():

    dataset = load_dataset()


    if dataset is None:

        return


    X, y = dataset


    feature_importance = analyze_feature_importance(
        X,
        y
    )


    create_chart(
        feature_importance
    )


    print("\n")
    print("=" * 60)
    print("ANALISIS SELESAI")
    print("=" * 60)


# =========================================================
# JALANKAN PROGRAM
# =========================================================

if __name__ == "__main__":

    main()