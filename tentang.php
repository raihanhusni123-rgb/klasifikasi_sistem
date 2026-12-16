<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Tentang Aplikasi - Driver Classifier
    </title>


    <style>

        /* ==========================================
           RESET
           ========================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;

            font-family:
                "Segoe UI",
                Arial,
                sans-serif;
        }


        html {
            scroll-behavior: smooth;
        }


        body {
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

            border-bottom:
                1px solid #e2e8f0;

            box-shadow:
                0 2px 10px rgba(15, 23, 42, 0.04);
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

            box-shadow:
                0 5px 12px
                rgba(37, 99, 235, 0.20);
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
           NAVIGATION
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

            box-shadow:
                0 4px 10px
                rgba(37, 99, 235, 0.20);
        }


        .nav-menu .nav-button {
            margin-left: 8px;

            background: #2563eb;
            color: white;

            padding: 10px 17px;

            border-radius: 9px;

            font-weight: 600;

            box-shadow:
                0 5px 12px
                rgba(37, 99, 235, 0.18);
        }


        .nav-menu .nav-button:hover {
            background: #1d4ed8;
            color: white;

            transform: translateY(-1px);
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

            border:
                1px solid #dbeafe;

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
        }


        .page-header p {
            max-width: 700px;

            margin: 0 auto;

            color: #64748b;

            font-size: 14px;

            line-height: 1.8;
        }


        /* ==========================================
           HERO TENTANG
           ========================================== */

        .about-hero {
            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );

            color: white;

            border-radius: 20px;

            padding: 35px;

            margin-bottom: 25px;

            display: grid;

            grid-template-columns: 90px 1fr;

            gap: 25px;

            align-items: center;

            box-shadow:
                0 15px 35px
                rgba(37, 99, 235, 0.18);
        }


        .about-icon {
            width: 82px;
            height: 82px;

            background:
                rgba(255, 255, 255, 0.14);

            border:
                1px solid
                rgba(255, 255, 255, 0.18);

            border-radius: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 42px;
        }


        .about-hero h2 {
            font-size: 24px;

            margin-bottom: 9px;
        }


        .about-hero p {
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

            border:
                1px solid #e5e7eb;

            box-shadow:
                0 5px 18px
                rgba(15, 23, 42, 0.04);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .card:hover {
            transform: translateY(-2px);

            box-shadow:
                0 10px 25px
                rgba(15, 23, 42, 0.07);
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


        .card p {
            color: #64748b;

            font-size: 14px;

            line-height: 1.9;

            margin-bottom: 12px;
        }


        .card p:last-child {
            margin-bottom: 0;
        }


        /* ==========================================
           TUJUAN PENELITIAN
           ========================================== */

        .purpose-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-top: 20px;
        }


        .purpose-item {
            background: #f8fafc;

            border:
                1px solid #e5e7eb;

            border-radius: 12px;

            padding: 20px;

            transition: all 0.25s ease;
        }


        .purpose-item:hover {
            background: #eff6ff;

            border-color: #bfdbfe;

            transform: translateY(-2px);
        }


        .purpose-icon {
            font-size: 25px;

            margin-bottom: 10px;
        }


        .purpose-item h3 {
            color: #1e3a8a;

            font-size: 15px;

            margin-bottom: 7px;
        }


        .purpose-item p {
            color: #64748b;

            font-size: 12px;

            line-height: 1.7;

            margin: 0;
        }


        /* ==========================================
           INFORMASI APLIKASI
           ========================================== */

        .info-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 12px;

            margin-top: 20px;
        }


        .info-item {
            display: flex;
            align-items: center;

            gap: 14px;

            padding: 16px;

            background: #fafcff;

            border:
                1px solid #e5e7eb;

            border-radius: 10px;
        }


        .info-icon {
            width: 38px;
            height: 38px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #dbeafe;

            color: #2563eb;

            border-radius: 9px;

            font-size: 17px;
        }


        .info-content span {
            display: block;

            color: #94a3b8;

            font-size: 11px;

            margin-bottom: 2px;
        }


        .info-content strong {
            color: #334155;

            font-size: 13px;
        }


        /* ==========================================
           TEKNOLOGI
           ========================================== */

        .technology {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 12px;

            margin-top: 20px;
        }


        .technology-item {
            text-align: center;

            padding: 20px 12px;

            background: #f8fafc;

            border:
                1px solid #e5e7eb;

            border-radius: 12px;

            transition: all 0.25s ease;
        }


        .technology-item:hover {
            background: #eff6ff;

            border-color: #bfdbfe;

            transform: translateY(-2px);
        }


        .technology-icon {
            font-size: 27px;

            margin-bottom: 9px;
        }


        .technology-item h3 {
            color: #1e3a8a;

            font-size: 14px;

            margin-bottom: 4px;
        }


        .technology-item p {
            color: #64748b;

            font-size: 11px;

            line-height: 1.5;

            margin: 0;
        }


        /* ==========================================
           ALUR APLIKASI
           ========================================== */

        .flow {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 12px;

            margin-top: 20px;
        }


        .flow-item {
            position: relative;

            text-align: center;

            padding: 20px 12px;

            background: #fafcff;

            border:
                1px solid #e5e7eb;

            border-radius: 12px;
        }


        .flow-number {
            width: 38px;
            height: 38px;

            margin: 0 auto 10px;

            background: #2563eb;

            color: white;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
            font-weight: 700;
        }


        .flow-item h3 {
            color: #1e3a8a;

            font-size: 14px;

            margin-bottom: 5px;
        }


        .flow-item p {
            color: #64748b;

            font-size: 11px;

            line-height: 1.5;

            margin: 0;
        }


        /* ==========================================
           IDENTITAS PENELITIAN
           ========================================== */

        .research-box {
            background: #eff6ff;

            border-left:
                4px solid #2563eb;

            padding: 20px 22px;

            border-radius: 10px;

            margin-top: 20px;
        }


        .research-box p {
            margin: 0;

            color: #475569;

            font-size: 14px;

            line-height: 1.8;
        }


        .research-box strong {
            color: #1e3a8a;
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


            .purpose-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .technology {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .flow {
                grid-template-columns:
                    repeat(2, 1fr);

                row-gap: 15px;
            }


            .info-grid {
                grid-template-columns: 1fr;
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


            .about-hero {
                grid-template-columns: 1fr;

                text-align: center;

                padding: 28px 22px;

                gap: 15px;
            }


            .about-icon {
                margin: auto;
            }


            .about-hero h2 {
                font-size: 21px;
            }


            .about-hero p {
                font-size: 13px;
            }


            .card {
                padding: 23px 20px;
            }


            .card-title h2 {
                font-size: 18px;
            }


            .purpose-grid,
            .technology,
            .flow {
                grid-template-columns: 1fr;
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


            .about-hero {
                border-radius: 16px;
            }


            .card {
                border-radius: 14px;

                padding: 20px 17px;
            }


            footer {
                padding:
                    23px 15px;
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

        <a href="tentang.php"
           class="">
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


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div class="badge">
            TENTANG APLIKASI
        </div>

        <h1>
            Tentang Driver Classifier
        </h1>

        <p>
            Informasi mengenai aplikasi klasifikasi perilaku
            driver ojek mahasiswa menggunakan metode
            Random Forest.
        </p>

    </div>


    <!-- ==========================================
         HERO
         ========================================== -->

    <div class="about-hero">

        <div class="about-icon">
            🏍️
        </div>

        <div>

            <h2>
                Driver Classifier
            </h2>

            <p>
                Driver Classifier merupakan aplikasi yang
                digunakan untuk melakukan klasifikasi perilaku
                driver ojek berdasarkan data penilaian
                penumpang. Sistem menggunakan metode
                Random Forest untuk menghasilkan kategori
                klasifikasi berdasarkan sembilan variabel
                penilaian.
            </p>

        </div>

    </div>


    <!-- ==========================================
         TENTANG PENELITIAN
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                📚
            </div>

            <h2>
                Tentang Penelitian
            </h2>

        </div>

        <p>
            Penelitian ini berfokus pada klasifikasi perilaku
            driver ojek mahasiswa di lingkungan Universitas
            Malikussaleh berdasarkan data hasil penilaian.
        </p>

        <p>
            Data penilaian digunakan sebagai input untuk
            membangun model klasifikasi menggunakan metode
            Random Forest. Model kemudian digunakan untuk
            menentukan kategori perilaku driver menjadi
            <strong>Baik</strong>,
            <strong>Cukup Baik</strong>, atau
            <strong>Kurang Baik</strong>.
        </p>

    </div>


    <!-- ==========================================
         TUJUAN APLIKASI
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                🎯
            </div>

            <h2>
                Tujuan Aplikasi
            </h2>

        </div>

        <div class="purpose-grid">

            <div class="purpose-item">

                <div class="purpose-icon">
                    📊
                </div>

                <h3>
                    Mengolah Data
                </h3>

                <p>
                    Membantu mengolah data penilaian driver
                    berdasarkan beberapa variabel yang telah
                    ditentukan.
                </p>

            </div>


            <div class="purpose-item">

                <div class="purpose-icon">
                    🤖
                </div>

                <h3>
                    Melakukan Klasifikasi
                </h3>

                <p>
                    Menggunakan model Random Forest untuk
                    menghasilkan klasifikasi perilaku driver.
                </p>

            </div>


            <div class="purpose-item">

                <div class="purpose-icon">
                    📈
                </div>

                <h3>
                    Mendukung Analisis
                </h3>

                <p>
                    Memberikan hasil klasifikasi yang dapat
                    digunakan sebagai bahan analisis terhadap
                    perilaku driver.
                </p>

            </div>

        </div>

    </div>


    <!-- ==========================================
         INFORMASI APLIKASI
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                ℹ️
            </div>

            <h2>
                Informasi Aplikasi
            </h2>

        </div>


        <div class="info-grid">

            <div class="info-item">

                <div class="info-icon">
                    🎓
                </div>

                <div class="info-content">

                    <span>
                        Objek Penelitian
                    </span>

                    <strong>
                        Driver Ojek Mahasiswa
                    </strong>

                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    🏫
                </div>

                <div class="info-content">

                    <span>
                        Lingkungan Penelitian
                    </span>

                    <strong>
                        Universitas Malikussaleh
                    </strong>

                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    🌳
                </div>

                <div class="info-content">

                    <span>
                        Metode
                    </span>

                    <strong>
                        Random Forest
                    </strong>

                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    📋
                </div>

                <div class="info-content">

                    <span>
                        Skala Penilaian
                    </span>

                    <strong>
                        Likert 1 – 5
                    </strong>

                </div>

            </div>

        </div>

    </div>


    <!-- ==========================================
         TEKNOLOGI
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                💻
            </div>

            <h2>
                Teknologi yang Digunakan
            </h2>

        </div>


        <p>
            Aplikasi memanfaatkan beberapa teknologi untuk
            membangun antarmuka, mengolah data, dan menjalankan
            proses klasifikasi.
        </p>


        <div class="technology">

            <div class="technology-item">

                <div class="technology-icon">
                    🌐
                </div>

                <h3>
                    HTML
                </h3>

                <p>
                    Membentuk struktur halaman aplikasi.
                </p>

            </div>


            <div class="technology-item">

                <div class="technology-icon">
                    🎨
                </div>

                <h3>
                    CSS
                </h3>

                <p>
                    Mengatur tampilan dan desain antarmuka.
                </p>

            </div>


            <div class="technology-item">

                <div class="technology-icon">
                    🐘
                </div>

                <h3>
                    PHP
                </h3>

                <p>
                    Menangani proses aplikasi dan data.
                </p>

            </div>


            <div class="technology-item">

                <div class="technology-icon">
                    🐍
                </div>

                <h3>
                    Python
                </h3>

                <p>
                    Menjalankan proses machine learning.
                </p>

            </div>

        </div>

    </div>


    <!-- ==========================================
         ALUR APLIKASI
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                ⚙️
            </div>

            <h2>
                Alur Penggunaan Aplikasi
            </h2>

        </div>


        <div class="flow">

            <div class="flow-item">

                <div class="flow-number">
                    1
                </div>

                <h3>
                    Input Data
                </h3>

                <p>
                    Pengguna memasukkan data penilaian
                    driver.
                </p>

            </div>


            <div class="flow-item">

                <div class="flow-number">
                    2
                </div>

                <h3>
                    Proses
                </h3>

                <p>
                    Data diproses oleh sistem menggunakan
                    model Random Forest.
                </p>

            </div>


            <div class="flow-item">

                <div class="flow-number">
                    3
                </div>

                <h3>
                    Klasifikasi
                </h3>

                <p>
                    Model menentukan kategori perilaku
                    driver.
                </p>

            </div>


            <div class="flow-item">

                <div class="flow-number">
                    4
                </div>

                <h3>
                    Hasil
                </h3>

                <p>
                    Sistem menampilkan hasil klasifikasi
                    kepada pengguna.
                </p>

            </div>

        </div>

    </div>


    <!-- ==========================================
         IDENTITAS PENELITIAN
         ========================================== -->

    <div class="card">

        <div class="card-title">

            <div class="card-icon">
                🎓
            </div>

            <h2>
                Hubungan dengan Penelitian
            </h2>

        </div>


        <p>
            Aplikasi ini merupakan bagian dari implementasi
            penelitian mengenai klasifikasi perilaku driver
            ojek mahasiswa menggunakan metode Random Forest.
        </p>


        <div class="research-box">

            <p>

                <strong>
                    Fokus penelitian:
                </strong>

                <br><br>

                Data penilaian driver →
                sembilan variabel input →
                model Random Forest →
                klasifikasi perilaku driver.

            </p>

        </div>

    </div>


</main>


<!-- ==========================================
     FOOTER
     ========================================== -->

<footer>

    <strong>
        Klasifikasi Perilaku Driver Ojek Mahasiswa
    </strong>

    <br>

    Menggunakan Metode Random Forest

    <br><br>

    © 2026 — Sistem Klasifikasi Driver

</footer>


</body>

</html>