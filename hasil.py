import mysql.connector
import matplotlib.pyplot as plt
from collections import Counter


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
# LABEL KLASIFIKASI
# =========================================================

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
        host=DB_CONFIG["host"],
        user=DB_CONFIG["user"],
        password=DB_CONFIG["password"],
        database=DB_CONFIG["database"]
    )


# =========================================================
# MEMBACA HASIL KLASIFIKASI
# =========================================================

def get_classification_data():

    conn = None
    cursor = None

    try:

        print("=" * 55)
        print("GRAFIK HASIL KLASIFIKASI RANDOM FOREST")
        print("=" * 55)

        print("\n[1] Menghubungkan ke database...")

        conn = connect_db()

        cursor = conn.cursor(dictionary=True)

        print("    Berhasil terhubung.")


        # -------------------------------------------------
        # Ambil hasil klasifikasi
        # -------------------------------------------------

        print("\n[2] Membaca data dari tbl_hasil_klasifikasi...")

        cursor.execute("""
            SELECT
                hasil_klasifikasi,
                COUNT(*) AS jumlah
            FROM tbl_hasil_klasifikasi
            WHERE hasil_klasifikasi IS NOT NULL
            AND hasil_klasifikasi != ''
            GROUP BY hasil_klasifikasi
        """)

        rows = cursor.fetchall()


        # -------------------------------------------------
        # Default jumlah setiap kelas
        # -------------------------------------------------

        jumlah = {
            "Baik": 0,
            "Cukup Baik": 0,
            "Kurang Baik": 0
        }


        # -------------------------------------------------
        # Masukkan hasil database
        # -------------------------------------------------

        for row in rows:

            label = row["hasil_klasifikasi"]

            if label in jumlah:

                jumlah[label] = int(row["jumlah"])


        # -------------------------------------------------
        # Total
        # -------------------------------------------------

        total = sum(jumlah.values())


        print("\n[3] HASIL KLASIFIKASI")

        print("-" * 55)

        for label in LABELS:

            print(
                f"{label:<15} : "
                f"{jumlah[label]:>5} data"
            )

        print("-" * 55)

        print(
            f"{'TOTAL':<15} : "
            f"{total:>5} data"
        )


        # -------------------------------------------------
        # Cek apakah ada data
        # -------------------------------------------------

        if total == 0:

            print("\nTidak ada data hasil klasifikasi.")

            return None


        # -------------------------------------------------
        # Hitung persentase
        # -------------------------------------------------

        persentase = {}

        for label in LABELS:

            persentase[label] = round(
                (jumlah[label] / total) * 100,
                2
            )


        print("\n[4] PERSENTASE")

        print("-" * 55)

        for label in LABELS:

            print(
                f"{label:<15} : "
                f"{persentase[label]:>6.2f}%"
            )

        print("-" * 55)


        return jumlah, persentase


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
# GRAFIK BATANG
# =========================================================

def create_bar_chart(jumlah):

    labels = LABELS

    values = [
        jumlah["Baik"],
        jumlah["Cukup Baik"],
        jumlah["Kurang Baik"]
    ]


    plt.figure(figsize=(10, 6))


    bars = plt.bar(
        labels,
        values
    )


    plt.title(
        "Hasil Klasifikasi Perilaku Driver Ojek Mahasiswa",
        fontsize=14
    )


    plt.xlabel(
        "Kelas Klasifikasi"
    )


    plt.ylabel(
        "Jumlah Data"
    )


    plt.grid(
        axis="y",
        alpha=0.3
    )


    # -----------------------------------------------------
    # Tampilkan angka di atas batang
    # -----------------------------------------------------

    for bar, value in zip(bars, values):

        plt.text(
            bar.get_x() + bar.get_width() / 2,
            bar.get_height(),
            str(value),
            ha="center",
            va="bottom",
            fontsize=11
        )


    plt.tight_layout()


    # -----------------------------------------------------
    # Simpan grafik
    # -----------------------------------------------------

    plt.savefig(
        "grafik_hasil_klasifikasi.png",
        dpi=300,
        bbox_inches="tight"
    )


    print(
        "\nGrafik batang disimpan sebagai:"
    )

    print(
        "grafik_hasil_klasifikasi.png"
    )


    plt.show()


# =========================================================
# GRAFIK PIE
# =========================================================

def create_pie_chart(jumlah, persentase):

    labels = LABELS

    values = [
        jumlah["Baik"],
        jumlah["Cukup Baik"],
        jumlah["Kurang Baik"]
    ]


    # -----------------------------------------------------
    # Jika seluruh data kosong
    # -----------------------------------------------------

    if sum(values) == 0:

        print(
            "\nTidak dapat membuat grafik pie "
            "karena tidak ada data."
        )

        return


    plt.figure(figsize=(8, 8))


    plt.pie(
        values,
        labels=labels,
        autopct="%1.2f%%",
        startangle=90
    )


    plt.title(
        "Persentase Hasil Klasifikasi",
        fontsize=14
    )


    plt.tight_layout()


    # -----------------------------------------------------
    # Simpan grafik
    # -----------------------------------------------------

    plt.savefig(
        "grafik_persentase_klasifikasi.png",
        dpi=300,
        bbox_inches="tight"
    )


    print(
        "\nGrafik pie disimpan sebagai:"
    )

    print(
        "grafik_persentase_klasifikasi.png"
    )


    plt.show()


# =========================================================
# PROGRAM UTAMA
# =========================================================

def main():

    result = get_classification_data()


    if result is None:

        return


    jumlah, persentase = result


    print("\n[5] Membuat grafik batang...")

    create_bar_chart(jumlah)


    print("\n[6] Membuat grafik persentase...")

    create_pie_chart(
        jumlah,
        persentase
    )


    print("\n" + "=" * 55)

    print(
        "PROSES PEMBUATAN GRAFIK SELESAI"
    )

    print("=" * 55)


# =========================================================
# JALANKAN PROGRAM
# =========================================================

if __name__ == "__main__":

    main()