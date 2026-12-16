
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Metode Random Forest - Driver Classifier
    </title>


    <style>

/* ==========================================
   RESET
   ========================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f8fafc;
    color: #1e293b;
    line-height: 1.6;
}


/* ==========================================
   NAVBAR
   ========================================== */

.navbar {
    width: 100%;
    height: 72px;
    background: rgba(255, 255, 255, 0.97);

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 7%;

    position: sticky;
    top: 0;
    z-index: 1000;

    border-bottom: 1px solid #e2e8f0;

    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}


/* ==========================================
   LOGO
   ========================================== */

.logo {
    display: flex;
    align-items: center;
    gap: 11px;
}

.logo-icon {
    width: 42px;
    height: 42px;

    background: #2563eb;
    color: white;

    border-radius: 11px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 21px;

    box-shadow: 0 5px 12px rgba(37, 99, 235, 0.20);
}

.logo-text h3 {
    color: #1e3a8a;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.2;
}

.logo-text span {
    color: #64748b;
    font-size: 10px;
    display: block;
    margin-top: 2px;
}


/* ==========================================
   NAVIGATION MENU
   ========================================== */

.nav-menu {
    display: flex;
    align-items: center;
    gap: 5px;
}

.nav-menu a {
    text-decoration: none;

    color: #64748b;

    padding: 9px 14px;

    border-radius: 8px;

    font-size: 14px;
    font-weight: 500;

    transition: all 0.25s ease;
}

.nav-menu a:hover {
    color: #2563eb;
    background: #eff6ff;
}

.nav-menu a.active {
    background: #2563eb;
    color: white;

    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.20);
}


/* ==========================================
   BUTTON MULAI KLASIFIKASI
   ========================================== */

.nav-menu .nav-button {
    margin-left: 8px;

    background: #2563eb;
    color: white;

    padding: 10px 17px;

    border-radius: 9px;

    font-weight: 600;

    box-shadow: 0 5px 12px rgba(37, 99, 235, 0.18);
}

.nav-menu .nav-button:hover {
    background: #1d4ed8;
    color: white;

    transform: translateY(-1px);

    box-shadow: 0 7px 16px rgba(37, 99, 235, 0.25);
}


/* ==========================================
   MAIN
   ========================================== */

.main {
    width: 100%;
    max-width: 1120px;

    margin: 0 auto;

    padding: 55px 25px 70px;
}


/* ==========================================
   PAGE HEADER
   ========================================== */

.page-header {
    text-align: center;
    margin-bottom: 42px;
}

.page-header .badge {
    display: inline-block;

    padding: 7px 15px;

    background: #eff6ff;
    color: #2563eb;

    border: 1px solid #dbeafe;

    border-radius: 50px;

    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;

    margin-bottom: 14px;
}

.page-header h1 {
    color: #172554;

    font-size: 38px;
    font-weight: 750;

    margin-bottom: 12px;

    letter-spacing: -0.5px;
}

.page-header p {
    max-width: 700px;

    margin: 0 auto;

    color: #64748b;

    font-size: 14px;
    line-height: 1.8;
}


/* ==========================================
   RANDOM FOREST INTRO
   ========================================== */

.intro {
    background: linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color: white;

    border-radius: 20px;

    padding: 34px;

    margin-bottom: 25px;

    display: grid;

    grid-template-columns: 90px 1fr;

    gap: 25px;

    align-items: center;

    box-shadow:
        0 15px 35px rgba(37, 99, 235, 0.18);
}

.intro-icon {
    width: 82px;
    height: 82px;

    background: rgba(255, 255, 255, 0.14);

    border: 1px solid rgba(255, 255, 255, 0.18);

    border-radius: 18px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 42px;
}

.intro h2 {
    font-size: 24px;
    font-weight: 700;

    margin-bottom: 9px;
}

.intro p {
    font-size: 14px;

    line-height: 1.8;

    opacity: 0.92;
}


/* ==========================================
   CARD
   ========================================== */

.card {
    background: white;

    border-radius: 16px;

    padding: 30px;

    margin-bottom: 22px;

    border: 1px solid #e5e7eb;

    box-shadow:
        0 5px 18px rgba(15, 23, 42, 0.04);

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
}

.card:hover {
    transform: translateY(-2px);

    box-shadow:
        0 10px 25px rgba(15, 23, 42, 0.07);
}


/* ==========================================
   CARD TITLE
   ========================================== */

.card-title {
    display: flex;
    align-items: center;

    gap: 12px;

    margin-bottom: 18px;
}

.card-icon {
    width: 40px;
    height: 40px;

    background: #eff6ff;
    color: #2563eb;

    border-radius: 10px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 19px;

    flex-shrink: 0;
}

.card-title h2 {
    color: #1e3a8a;

    font-size: 20px;
    font-weight: 700;
}

.card > p {
    color: #64748b;

    font-size: 14px;

    line-height: 1.9;

    margin-bottom: 12px;
}


/* ==========================================
   KEUNGGULAN RANDOM FOREST
   ========================================== */

.advantages {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;

    margin-top: 20px;
}

.advantage {
    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 12px;

    padding: 20px;

    transition: all 0.25s ease;
}

.advantage:hover {
    background: #eff6ff;

    border-color: #bfdbfe;

    transform: translateY(-2px);
}

.advantage-icon {
    font-size: 25px;

    margin-bottom: 10px;
}

.advantage h3 {
    color: #1e3a8a;

    font-size: 15px;

    margin-bottom: 7px;
}

.advantage p {
    color: #64748b;

    font-size: 12px;

    line-height: 1.7;

    margin: 0;
}


/* ==========================================
   ALUR RANDOM FOREST
   ========================================== */

.process {
    display: grid;

    grid-template-columns: repeat(5, 1fr);

    gap: 12px;

    margin-top: 25px;
}

.process-item {
    text-align: center;

    position: relative;

    padding: 5px;
}

.process-number {
    width: 42px;
    height: 42px;

    margin: 0 auto 12px;

    border-radius: 50%;

    background: #2563eb;
    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    font-weight: 700;
    font-size: 14px;

    box-shadow:
        0 5px 12px rgba(37, 99, 235, 0.20);
}

.process-item h3 {
    font-size: 13px;

    color: #1e3a8a;

    margin-bottom: 5px;
}

.process-item p {
    color: #64748b;

    font-size: 11px;

    line-height: 1.5;

    margin: 0;
}


/* ==========================================
   VARIABEL
   ========================================== */

.variable-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 12px;

    margin-top: 20px;
}

.variable {
    padding: 15px;

    border: 1px solid #e5e7eb;

    border-radius: 10px;

    background: #fafcff;

    display: flex;
    align-items: center;

    gap: 10px;

    transition: all 0.2s ease;
}

.variable:hover {
    border-color: #bfdbfe;

    background: #eff6ff;
}

.variable-number {
    width: 28px;
    height: 28px;

    flex-shrink: 0;

    background: #dbeafe;
    color: #2563eb;

    border-radius: 7px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 12px;
    font-weight: 700;
}

.variable span {
    font-size: 13px;

    color: #475569;

    font-weight: 500;
}


/* ==========================================
   SKALA LIKERT
   ========================================== */

.scale {
    display: grid;

    grid-template-columns: repeat(5, 1fr);

    gap: 10px;

    margin-top: 20px;
}

.scale-item {
    text-align: center;

    padding: 15px 8px;

    border-radius: 10px;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    color: #1e3a8a;

    transition: all 0.2s ease;
}

.scale-item:hover {
    background: #dbeafe;

    transform: translateY(-2px);
}

.scale-item strong {
    display: block;

    font-size: 20px;

    color: #2563eb;

    margin-bottom: 5px;
}

.scale-item span {
    font-size: 11px;
}


/* ==========================================
   HUBUNGAN PENELITIAN
   ========================================== */

.research-box {
    background: #eff6ff;

    border-left: 4px solid #2563eb;

    padding: 20px 22px;

    border-radius: 10px;

    margin-top: 20px;
}

.research-box p {
    margin: 0;

    color: #475569;

    line-height: 1.8;
}

.research-box strong {
    color: #1e3a8a;
}


/* ==========================================
   KLASIFIKASI
   ========================================== */

.classification {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;

    margin-top: 20px;
}

.class-item {
    padding: 22px 18px;

    border-radius: 12px;

    text-align: center;

    border: 1px solid #e5e7eb;

    background: #fafafa;

    transition: all 0.25s ease;
}

.class-item:hover {
    background: #eff6ff;

    border-color: #bfdbfe;

    transform: translateY(-2px);
}

.class-item .class-icon {
    font-size: 25px;

    margin-bottom: 10px;
}

.class-item h3 {
    color: #1e3a8a;

    font-size: 16px;

    margin-bottom: 7px;
}

.class-item p {
    color: #64748b;

    font-size: 12px;

    line-height: 1.6;

    margin: 0;
}


/* ==========================================
   FOOTER
   ========================================== */

footer {
    background: #172554;

    color: #cbd5e1;

    text-align: center;

    padding: 27px 20px;

    font-size: 12px;

    line-height: 1.7;
}

footer strong {
    color: white;

    font-size: 13px;
}


/* ==========================================
   RESPONSIVE TABLET
   ========================================== */

@media (max-width: 900px) {

    .navbar {
        padding: 0 4%;
    }

    .nav-menu {
        gap: 2px;
    }

    .nav-menu a {
        padding: 8px 9px;
        font-size: 13px;
    }

    .nav-menu .nav-button {
        margin-left: 3px;
        padding: 9px 12px;
    }

    .process {
        grid-template-columns: repeat(3, 1fr);
        row-gap: 25px;
    }

    .advantages,
    .variable-grid,
    .classification {
        grid-template-columns: repeat(2, 1fr);
    }
}


/* ==========================================
   RESPONSIVE MOBILE
   ========================================== */

@media (max-width: 700px) {

    .navbar {
        height: auto;

        padding: 15px 20px;

        flex-direction: column;

        gap: 14px;
    }

    .nav-menu {
        width: 100%;

        display: flex;

        flex-wrap: wrap;

        justify-content: center;

        gap: 5px;
    }

    .nav-menu a {
        font-size: 12px;

        padding: 8px 10px;
    }

    .nav-menu .nav-button {
        margin-left: 0;
    }

    .main {
        padding:
            40px 18px 55px;
    }

    .page-header {
        margin-bottom: 32px;
    }

    .page-header h1 {
        font-size: 30px;
    }

    .page-header p {
        font-size: 13px;
    }

    .intro {
        grid-template-columns: 1fr;

        text-align: center;

        padding: 28px 22px;

        gap: 15px;
    }

    .intro-icon {
        margin: auto;
    }

    .intro h2 {
        font-size: 21px;
    }

    .intro p {
        font-size: 13px;
    }

    .card {
        padding: 23px 20px;
    }

    .card-title h2 {
        font-size: 18px;
    }

    .advantages,
    .variable-grid,
    .classification {
        grid-template-columns: 1fr;
    }

    .process {
        grid-template-columns: repeat(2, 1fr);

        gap: 25px 12px;
    }

    .scale {
        grid-template-columns: repeat(2, 1fr);
    }
}


/* ==========================================
   RESPONSIVE SMALL MOBILE
   ========================================== */

@media (max-width: 450px) {

    .logo-text h3 {
        font-size: 15px;
    }

    .logo-text span {
        font-size: 9px;
    }

    .main {
        padding:
            35px 14px 45px;
    }

    .page-header h1 {
        font-size: 27px;
    }

    .intro {
        border-radius: 16px;
    }

    .card {
        border-radius: 14px;

        padding: 20px 17px;
    }

    .process {
        grid-template-columns: 1fr;
    }

    .scale {
        grid-template-columns: 1fr;
    }

    footer {
        padding: 23px 15px;
    }
}

    </style>

</head>


<body>


<!-- ==========================================
     NAVBAR
     ========================================== -->

<nav class="navbar">


    <div class="logo">

        <div class="logo-icon">
            🏍️
        </div>

        <div class="logo-text">

            <h3>
                Driver Classifier
            </h3>

            <span>
                Random Forest
            </span>

        </div>

    </div>


   <div class="nav-menu">

        <a href="index.php">
            Dashboard
        </a>

        <a href="evaluasi.php">
            Evaluasi
        </a>

        <a href="metode.php">
            Metode
        </a>

        <a href="tentang.php">
            Tentang Aplikasi
        </a>

        <a href="form.php"
           class="nav-button">

            Mulai Klasifikasi

        </a>

    </div>

</nav>


<!-- ==========================================
     MAIN
     ========================================== -->

<main class="main">


    <!-- HEADER -->

    <div class="page-header">

        <div class="badge">
            METODE KLASIFIKASI
        </div>

        <h1>
            Random Forest
        </h1>

        <p>

            Metode pembelajaran mesin yang digunakan
            dalam sistem untuk mengklasifikasikan
            perilaku driver ojek online berdasarkan
            data penilaian.

        </p>

    </div>


    <!-- ==========================================
         RANDOM FOREST
         ========================================== -->

    <div class="intro">

        <div class="intro-icon">
            🌳
        </div>


        <div>

            <h2>
                Apa itu Random Forest?
            </h2>

            <p>

                Random Forest merupakan metode
                machine learning yang menggunakan
                banyak decision tree untuk menghasilkan
                suatu prediksi atau klasifikasi.

                Setiap decision tree melakukan proses
                pembelajaran berdasarkan data yang
                tersedia, kemudian hasil dari beberapa
                tree digabungkan untuk menentukan
                kelas akhir.

            </p>

        </div>

    </div>


    <!-- ==========================================
         CARA KERJA
         ========================================== -->

    <div class="card">


        <div class="card-title">

            <div class="card-icon">
                ⚙️
            </div>

            <h2>
                Cara Kerja Random Forest
            </h2>

        </div>


        <p>

            Dalam penelitian ini, Random Forest digunakan
            untuk mempelajari pola hubungan antara
            sembilan variabel penilaian dengan kategori
            perilaku driver.

        </p>


        <div class="process">


            <div class="process-item">

                <div class="process-number">
                    1
                </div>

                <h3>
                    Data
                </h3>

                <p>
                    Data penilaian driver
                    dikumpulkan.
                </p>

            </div>


            <div class="process-item">

                <div class="process-number">
                    2
                </div>

                <h3>
                    Training
                </h3>

                <p>
                    Model mempelajari
                    pola dari data.
                </p>

            </div>


            <div class="process-item">

                <div class="process-number">
                    3
                </div>

                <h3>
                    Decision Tree
                </h3>

                <p>
                    Banyak pohon keputusan
                    dibentuk.
                </p>

            </div>


            <div class="process-item">

                <div class="process-number">
                    4
                </div>

                <h3>
                    Voting
                </h3>

                <p>
                    Hasil tree digabungkan
                    melalui voting.
                </p>

            </div>


            <div class="process-item">

                <div class="process-number">
                    5
                </div>

                <h3>
                    Klasifikasi
                </h3>

                <p>
                    Kategori perilaku
                    ditentukan.
                </p>

            </div>


        </div>

    </div>


    <!-- ==========================================
         KEUNGGULAN
         ========================================== -->

    <div class="card">


        <div class="card-title">

            <div class="card-icon">
                ⭐
            </div>

            <h2>
                Mengapa Random Forest?
            </h2>

        </div>


        <div class="advantages">


            <div class="advantage">

                <div class="advantage-icon">
                    🌳
                </div>

                <h3>
                    Banyak Decision Tree
                </h3>

                <p>

                    Random Forest menggunakan
                    gabungan beberapa decision tree
                    sehingga tidak hanya bergantung
                    pada satu pohon keputusan.

                </p>

            </div>


            <div class="advantage">

                <div class="advantage-icon">
                    📊
                </div>

                <h3>
                    Cocok untuk Data Penilaian
                </h3>

                <p>

                    Metode dapat digunakan untuk
                    mengolah beberapa variabel
                    penilaian yang digunakan sebagai
                    fitur klasifikasi.

                </p>

            </div>


            <div class="advantage">

                <div class="advantage-icon">
                    🎯
                </div>

                <h3>
                    Menghasilkan Klasifikasi
                </h3>

                <p>

                    Hasil dari beberapa decision tree
                    digunakan untuk menentukan
                    kelas prediksi akhir.

                </p>

            </div>


        </div>

    </div>


    <!-- ==========================================
         VARIABEL PENELITIAN
         ========================================== -->

    <div class="card">


        <div class="card-title">

            <div class="card-icon">
                📋
            </div>

            <h2>
                Variabel yang Digunakan
            </h2>

        </div>


        <p>

            Sistem menggunakan sembilan variabel
            sebagai fitur input dalam proses klasifikasi.
            Setiap variabel diberikan nilai berdasarkan
            skala penilaian 1 sampai 5.

        </p>


        <div class="variable-grid">


            <div class="variable">

                <div class="variable-number">1</div>

                <span>
                    Kondisi Driver
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">2</div>

                <span>
                    Ketepatan Waktu
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">3</div>

                <span>
                    Sikap Driver
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">4</div>

                <span>
                    Kenyamanan Berkendara
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">5</div>

                <span>
                    Komunikasi
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">6</div>

                <span>
                    Harga
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">7</div>

                <span>
                    Keamanan Berkendara
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">8</div>

                <span>
                    Aturan Berkendara
                </span>

            </div>


            <div class="variable">

                <div class="variable-number">9</div>

                <span>
                    Kondisi Kendaraan
                </span>

            </div>


        </div>


        <!-- SKALA -->

        <div class="scale">


            <div class="scale-item">

                <strong>1</strong>

                <span>
                    Sangat Buruk
                </span>

            </div>


            <div class="scale-item">

                <strong>2</strong>

                <span>
                    Buruk
                </span>

            </div>


            <div class="scale-item">

                <strong>3</strong>

                <span>
                    Cukup
                </span>

            </div>


            <div class="scale-item">

                <strong>4</strong>

                <span>
                    Baik
                </span>

            </div>


            <div class="scale-item">

                <strong>5</strong>

                <span>
                    Sangat Baik
                </span>

            </div>


        </div>

    </div>


    <!-- ==========================================
         HUBUNGAN DENGAN PENELITIAN
         ========================================== -->

    <div class="card">


        <div class="card-title">

            <div class="card-icon">
                🔗
            </div>

            <h2>
                Hubungan Random Forest dengan Penelitian
            </h2>

        </div>


        <p>

            Penelitian ini berfokus pada klasifikasi
            perilaku driver ojek online berdasarkan
            penilaian terhadap beberapa aspek pelayanan
            dan berkendara.

        </p>


        <p>

            Sembilan variabel yang digunakan berperan
            sebagai fitur atau variabel input dalam
            model Random Forest. Data tersebut digunakan
            untuk mengenali pola yang terdapat pada data
            penelitian sehingga model dapat menghasilkan
            klasifikasi terhadap perilaku driver.

        </p>


        <div class="research-box">

            <p>

                <strong>Hubungan dalam penelitian:</strong><br><br>

                Data penilaian 9 variabel →
                Random Forest →
                proses pembentukan decision tree →
                voting hasil tree →
                klasifikasi perilaku driver.

            </p>

        </div>

    </div>


    <!-- ==========================================
         KATEGORI HASIL
         ========================================== -->

    <div class="card">


        <div class="card-title">

            <div class="card-icon">
                🎯
            </div>

            <h2>
                Kategori Klasifikasi
            </h2>

        </div>


        <p>

            Berdasarkan sistem penelitian, hasil
            klasifikasi digunakan untuk menentukan
            kategori perilaku driver.

        </p>


        <div class="classification">


            <div class="class-item">

                <div class="class-icon">
                    👍
                </div>

                <h3>
                    Baik
                </h3>

                <p>

                    Menunjukkan hasil klasifikasi
                    perilaku driver pada kategori
                    baik.

                </p>

            </div>


            <div class="class-item">

                <div class="class-icon">
                    👌
                </div>

                <h3>
                    Cukup Baik
                </h3>

                <p>

                    Menunjukkan hasil klasifikasi
                    perilaku driver pada kategori
                    cukup baik.

                </p>

            </div>


            <div class="class-item">

                <div class="class-icon">
                    📌
                </div>

                <h3>
                    Kurang Baik
                </h3>

                <p>

                    Menunjukkan hasil klasifikasi
                    perilaku driver pada kategori
                    kurang baik.

                </p>

            </div>


        </div>

    </div>


</main>


<!-- ==========================================
     FOOTER
     ========================================== -->

<footer>

    <strong>
        Klasifikasi Perilaku Driver Ojek Online
    </strong>

    <br>

    Menggunakan Metode Random Forest

    <br><br>

    © 2026 — Sistem Klasifikasi Driver

</footer>


</body>

</html>

