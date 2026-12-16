import mysql.connector
import numpy as np
import matplotlib.pyplot as plt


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
# NAMA VARIABEL UNTUK DITAMPILKAN
# =========================================================

FEATURE_NAMES = {
    "kondisi_driver": "Kondisi Driver",
    "ketepatan_waktu": "Ketepatan Waktu",
    "sikap_driver": "Sikap Driver",
    "kenyamanan_berkendara": "Kenyamanan Berkendara",
    "komunikasi": "Komunikasi",
    "harga": "Harga",
    "keamanan_berkendara": "Keamanan Berkendara",
    "aturan_berkendara": "Aturan Berkendara",
    "kondisi_kendaraan": "Kondisi Kendaraan"
}


# =========================================================
# URUTAN LABEL
# =========================================================

LABELS = [
    "Kurang Baik",
    "Baik",
    "Sangat Baik"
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
# MEMBACA DATA DARI DATABASE
# =========================================================

def load_data():

    conn = None
    cursor = None

    try:

        print("=" * 70)
        print("ANALISIS PENILAIAN VARIABEL DRIVER")
        print("=" * 70)

        print("\n[1] Menghubungkan ke database...")

        conn = connect_db()

        cursor = conn.cursor(dictionary=True)

        print("    Berhasil terhubung.")


        # -------------------------------------------------
        # SQL
        # -------------------------------------------------

        columns = ", ".join(FEATURES)

        query = f"""
            SELECT
                id,
                nama_driver,
                {columns},
                label
            FROM tbl_kuesioner
            WHERE label IS NOT NULL
            AND label != ''
            ORDER BY id ASC
        """


        cursor.execute(query)

        rows = cursor.fetchall()


        if len(rows) == 0:

            print("\nERROR: Tidak ada data pada tbl_kuesioner.")

            return None


        print(
            f"    Total data ditemukan: {len(rows)}"
        )


        return rows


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
# VALIDASI SKOR
# =========================================================

def validate_score(value):

    try:

        score = float(value)

        if score < 1 or score > 5:

            return None

        return score

    except:

        return None


# =========================================================
# ANALISIS SELURUH DATA
# =========================================================

def analyze_all_data(rows):

    print("\n[2] Menganalisis seluruh data...")


    # -----------------------------------------------------
    # Menyimpan skor
    # -----------------------------------------------------

    scores = {
        feature: []
        for feature in FEATURES
    }


    # -----------------------------------------------------
    # Frekuensi menjadi skor tertinggi
    # -----------------------------------------------------

    highest_count = {
        feature: 0
        for feature in FEATURES
    }


    total_valid = 0


    # -----------------------------------------------------
    # Proses setiap responden
    # -----------------------------------------------------

    for row in rows:

        respondent_scores = {}

        valid = True


        for feature in FEATURES:

            score = validate_score(
                row[feature]
            )


            if score is None:

                valid = False

                break


            respondent_scores[feature] = score

            scores[feature].append(score)


        if not valid:

            continue


        total_valid += 1


        # -------------------------------------------------
        # Cari skor maksimum
        # -------------------------------------------------

        max_score = max(
            respondent_scores.values()
        )


        # -------------------------------------------------
        # Semua variabel yang memperoleh
        # skor maksimum dihitung
        # -------------------------------------------------

        for feature in FEATURES:

            if respondent_scores[feature] == max_score:

                highest_count[feature] += 1


    # -----------------------------------------------------
    # Rata-rata
    # -----------------------------------------------------

    average_scores = {}


    for feature in FEATURES:

        if len(scores[feature]) > 0:

            average_scores[feature] = round(
                np.mean(scores[feature]),
                2
            )

        else:

            average_scores[feature] = 0


    return (
        total_valid,
        average_scores,
        highest_count
    )


# =========================================================
# TAMPILKAN HASIL SELURUH DATA
# =========================================================

def display_all_results(
    total_valid,
    average_scores,
    highest_count
):

    print("\n")

    print("=" * 80)

    print("HASIL ANALISIS SELURUH DATA")

    print("=" * 80)


    print(
        f"{'Peringkat':<12}"
        f"{'Variabel':<30}"
        f"{'Rata-rata':<15}"
        f"{'Skor Tertinggi':<15}"
    )

    print("-" * 80)


    # -----------------------------------------------------
    # Ranking berdasarkan rata-rata
    # -----------------------------------------------------

    ranking = sorted(
        FEATURES,
        key=lambda x: average_scores[x],
        reverse=True
    )


    for index, feature in enumerate(
        ranking,
        start=1
    ):

        print(
            f"{index:<12}"
            f"{FEATURE_NAMES[feature]:<30}"
            f"{average_scores[feature]:<15.2f}"
            f"{highest_count[feature]:<15}"
        )


    print("-" * 80)

    print(
        f"Jumlah data valid: {total_valid}"
    )


    # -----------------------------------------------------
    # Variabel paling tinggi berdasarkan rata-rata
    # -----------------------------------------------------

    dominant_average = ranking[0]


    print("\nVARIABEL DENGAN RATA-RATA TERTINGGI:")

    print(
        f"→ {FEATURE_NAMES[dominant_average]}"
    )

    print(
        f"  Rata-rata: {average_scores[dominant_average]:.2f}"
    )


    # -----------------------------------------------------
    # Variabel paling sering mendapatkan skor maksimum
    # -----------------------------------------------------

    dominant_highest = max(
        FEATURES,
        key=lambda x: highest_count[x]
    )


    print("\nVARIABEL YANG PALING SERING MENDAPATKAN SKOR TERTINGGI:")

    print(
        f"→ {FEATURE_NAMES[dominant_highest]}"
    )

    print(
        f"  Frekuensi: {highest_count[dominant_highest]} responden"
    )


# =========================================================
# GRAFIK RATA-RATA SEMUA VARIABEL
# =========================================================

def create_average_chart(
    average_scores
):

    ranking = sorted(
        FEATURES,
        key=lambda x: average_scores[x]
    )


    names = [
        FEATURE_NAMES[feature]
        for feature in ranking
    ]


    values = [
        average_scores[feature]
        for feature in ranking
    ]


    plt.figure(
        figsize=(11, 7)
    )


    bars = plt.barh(
        names,
        values
    )


    plt.title(
        "Rata-rata Skor Setiap Variabel",
        fontsize=16
    )


    plt.xlabel(
        "Rata-rata Skor"
    )


    plt.ylabel(
        "Variabel"
    )


    plt.xlim(
        0,
        5
    )


    plt.grid(
        axis="x",
        alpha=0.3
    )


    # -----------------------------------------------------
    # Angka pada batang
    # -----------------------------------------------------

    for bar, value in zip(
        bars,
        values
    ):

        plt.text(
            value,
            bar.get_y()
            + bar.get_height() / 2,

            f" {value:.2f}",

            va="center"
        )


    plt.tight_layout()


    plt.savefig(
        "grafik_rata_rata_variabel.png",
        dpi=300,
        bbox_inches="tight"
    )


    print(
        "\nGrafik disimpan:"
    )

    print(
        "grafik_rata_rata_variabel.png"
    )


    plt.show()


# =========================================================
# GRAFIK FREKUENSI SKOR TERTINGGI
# =========================================================

def create_highest_score_chart(
    highest_count
):

    ranking = sorted(
        FEATURES,
        key=lambda x: highest_count[x]
    )


    names = [
        FEATURE_NAMES[feature]
        for feature in ranking
    ]


    values = [
        highest_count[feature]
        for feature in ranking
    ]


    plt.figure(
        figsize=(11, 7)
    )


    bars = plt.barh(
        names,
        values
    )


    plt.title(
        "Frekuensi Variabel Mendapatkan Skor Tertinggi",
        fontsize=16
    )


    plt.xlabel(
        "Jumlah Responden"
    )


    plt.ylabel(
        "Variabel"
    )


    plt.grid(
        axis="x",
        alpha=0.3
    )


    # -----------------------------------------------------
    # Angka
    # -----------------------------------------------------

    for bar, value in zip(
        bars,
        values
    ):

        plt.text(
            value,
            bar.get_y()
            + bar.get_height() / 2,

            f" {value}",

            va="center"
        )


    plt.tight_layout()


    plt.savefig(
        "grafik_variabel_skor_tertinggi.png",
        dpi=300,
        bbox_inches="tight"
    )


    print(
        "\nGrafik disimpan:"
    )

    print(
        "grafik_variabel_skor_tertinggi.png"
    )


    plt.show()


# =========================================================
# ANALISIS BERDASARKAN LABEL
# =========================================================

def analyze_by_label(rows):

    print("\n")

    print("=" * 80)

    print("ANALISIS VARIABEL BERDASARKAN KELAS PENILAIAN")

    print("=" * 80)


    results = {}


    for label in LABELS:

        # -------------------------------------------------
        # Ambil data berdasarkan label
        # -------------------------------------------------

        label_rows = [

            row

            for row in rows

            if str(row["label"]).strip()
            == label

        ]


        print("\n")

        print("-" * 70)

        print(
            f"KELAS: {label}"
        )

        print("-" * 70)


        print(
            f"Jumlah data: {len(label_rows)}"
        )


        if len(label_rows) == 0:

            print(
                "Tidak terdapat data untuk kelas ini."
            )

            continue


        # -------------------------------------------------
        # Hitung rata-rata
        # -------------------------------------------------

        averages = {}


        for feature in FEATURES:

            values = []


            for row in label_rows:

                score = validate_score(
                    row[feature]
                )


                if score is not None:

                    values.append(score)


            if values:

                averages[feature] = round(
                    np.mean(values),
                    2
                )

            else:

                averages[feature] = 0


        # -------------------------------------------------
        # Ranking
        # -------------------------------------------------

        ranking = sorted(
            FEATURES,
            key=lambda x: averages[x],
            reverse=True
        )


        print(
            f"\n{'Peringkat':<12}"
            f"{'Variabel':<30}"
            f"{'Rata-rata':<12}"
        )


        print("-" * 55)


        for index, feature in enumerate(
            ranking,
            start=1
        ):

            print(
                f"{index:<12}"
                f"{FEATURE_NAMES[feature]:<30}"
                f"{averages[feature]:<12.2f}"
            )


        # -------------------------------------------------
        # Variabel tertinggi
        # -------------------------------------------------

        dominant = ranking[0]


        print("\nVariabel dengan nilai rata-rata tertinggi:")

        print(
            f"→ {FEATURE_NAMES[dominant]}"
        )

        print(
            f"  Nilai rata-rata: {averages[dominant]:.2f}"
        )


        results[label] = averages


    return results


# =========================================================
# GRAFIK PERBANDINGAN KELAS
# =========================================================

def create_class_comparison_chart(
    results
):

    # -----------------------------------------------------
    # Pastikan semua kelas tersedia
    # -----------------------------------------------------

    available_labels = [

        label

        for label in LABELS

        if label in results

    ]


    if len(available_labels) == 0:

        return


    # -----------------------------------------------------
    # Posisi variabel
    # -----------------------------------------------------

    x = np.arange(
        len(FEATURES)
    )


    width = 0.25


    plt.figure(
        figsize=(15, 8)
    )


    # -----------------------------------------------------
    # Buat batang setiap kelas
    # -----------------------------------------------------

    for index, label in enumerate(
        available_labels
    ):

        values = [

            results[label][feature]

            for feature in FEATURES

        ]


        positions = (

            x

            + (
                index
                - (len(available_labels) - 1) / 2
            )
            * width

        )


        plt.bar(
            positions,
            values,
            width=width,
            label=label
        )


    # -----------------------------------------------------
    # Label
    # -----------------------------------------------------

    plt.title(
        "Perbandingan Rata-rata Skor Variabel Berdasarkan Kelas",
        fontsize=16
    )


    plt.xlabel(
        "Variabel"
    )


    plt.ylabel(
        "Rata-rata Skor"
    )


    plt.xticks(
        x,
        [
            FEATURE_NAMES[feature]
            for feature in FEATURES
        ],
        rotation=45,
        ha="right"
    )


    plt.ylim(
        0,
        5
    )


    plt.legend()


    plt.grid(
        axis="y",
        alpha=0.3
    )


    plt.tight_layout()


    plt.savefig(
        "grafik_perbandingan_kelas.png",
        dpi=300,
        bbox_inches="tight"
    )


    print(
        "\nGrafik disimpan:"
    )

    print(
        "grafik_perbandingan_kelas.png"
    )


    plt.show()


# =========================================================
# PROGRAM UTAMA
# =========================================================

def main():

    # -----------------------------------------------------
    # Ambil data
    # -----------------------------------------------------

    rows = load_data()


    if rows is None:

        return


    # -----------------------------------------------------
    # Analisis seluruh data
    # -----------------------------------------------------

    (
        total_valid,
        average_scores,
        highest_count

    ) = analyze_all_data(rows)


    # -----------------------------------------------------
    # Tampilkan hasil
    # -----------------------------------------------------

    display_all_results(
        total_valid,
        average_scores,
        highest_count
    )


    # -----------------------------------------------------
    # Grafik rata-rata
    # -----------------------------------------------------

    print(
        "\n[3] Membuat grafik rata-rata..."
    )


    create_average_chart(
        average_scores
    )


    # -----------------------------------------------------
    # Grafik skor tertinggi
    # -----------------------------------------------------

    print(
        "\n[4] Membuat grafik frekuensi skor tertinggi..."
    )


    create_highest_score_chart(
        highest_count
    )


    # -----------------------------------------------------
    # Analisis berdasarkan kelas
    # -----------------------------------------------------

    print(
        "\n[5] Menganalisis setiap kelas..."
    )


    results = analyze_by_label(
        rows
    )


    # -----------------------------------------------------
    # Grafik perbandingan kelas
    # -----------------------------------------------------

    print(
        "\n[6] Membuat grafik perbandingan kelas..."
    )


    create_class_comparison_chart(
        results
    )


    # -----------------------------------------------------
    # SELESAI
    # -----------------------------------------------------

    print("\n")

    print("=" * 70)

    print(
        "ANALISIS SELESAI"
    )

    print("=" * 70)

    


# =========================================================
# JALANKAN
# =========================================================

if __name__ == "__main__":

    main()