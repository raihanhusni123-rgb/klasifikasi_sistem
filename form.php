<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Penilaian Driver - Driver Classifier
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

            max-width: 1000px;

            margin: 0 auto;

            padding: 50px 25px 70px;
        }


        /* ==========================================
           PAGE HEADER
           ========================================== */

        .page-header {
            text-align: center;

            margin-bottom: 35px;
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

            font-size: 34px;

            font-weight: 750;

            margin-bottom: 10px;
        }


        .page-header p {
            max-width: 650px;

            margin: 0 auto;

            color: #64748b;

            font-size: 14px;

            line-height: 1.8;
        }


        /* ==========================================
           FORM CONTAINER
           ========================================== */

        .form-container {
            background: white;

            border:
                1px solid #e5e7eb;

            border-radius: 18px;

            padding: 32px;

            box-shadow:
                0 8px 25px
                rgba(15, 23, 42, 0.05);
        }


        /* ==========================================
           SECTION
           ========================================== */

        .section {
            margin-bottom: 30px;
        }


        .section:last-child {
            margin-bottom: 0;
        }


        .section-title {
            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 20px;

            padding-bottom: 13px;

            border-bottom:
                1px solid #e5e7eb;
        }


        .section-icon {
            width: 40px;
            height: 40px;

            flex-shrink: 0;

            background: #eff6ff;

            color: #2563eb;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 19px;
        }


        .section-title h2 {
            color: #1e3a8a;

            font-size: 19px;

            font-weight: 700;
        }


        .section-title p {
            color: #94a3b8;

            font-size: 11px;

            margin-top: 2px;
        }


        /* ==========================================
           DRIVER DATA
           ========================================== */

        .driver-box {
            background:
                linear-gradient(
                    135deg,
                    #f8fbff,
                    #f1f6ff
                );

            border:
                1px solid #dbeafe;

            border-radius: 13px;

            padding: 20px;
        }


        .form-group {
            margin-bottom: 20px;
        }


        .form-group:last-child {
            margin-bottom: 0;
        }


        label {
            display: block;

            font-size: 13px;

            font-weight: 600;

            color: #334155;

            margin-bottom: 8px;
        }


        .required {
            color: #2563eb;
        }


        input[type="text"],
        select {

            width: 100%;

            padding: 12px 14px;

            border:
                1px solid #d1d5db;

            border-radius: 9px;

            background: white;

            font-size: 14px;

            color: #374151;

            outline: none;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }


        input[type="text"]::placeholder {
            color: #9ca3af;
        }


        input[type="text"]:focus,
        select:focus {

            border-color: #2563eb;

            background: white;

            box-shadow:
                0 0 0 3px
                rgba(37, 99, 235, 0.10);
        }


        select {
            cursor: pointer;
        }


        /* ==========================================
           SCALE INFO
           ========================================== */

        .scale-info {
            background: #eff6ff;

            border:
                1px solid #dbeafe;

            border-left:
                4px solid #2563eb;

            padding: 17px 18px;

            border-radius: 10px;

            margin-bottom: 25px;

            color: #475569;

            font-size: 13px;

            line-height: 1.7;
        }


        .scale-info-title {
            display: block;

            color: #1e3a8a;

            font-size: 13px;

            font-weight: 700;

            margin-bottom: 10px;
        }


        .scale-list {
            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 8px;
        }


        .scale-item {
            background: white;

            border:
                1px solid #dbeafe;

            border-radius: 8px;

            padding: 8px 5px;

            text-align: center;

            font-size: 11px;

            color: #64748b;
        }


        .scale-item strong {
            display: block;

            color: #2563eb;

            font-size: 16px;

            margin-bottom: 2px;
        }


        /* ==========================================
           QUESTION GRID
           ========================================== */

        .question-grid {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 15px;
        }


        .question-card {
            background: #fafcff;

            border:
                1px solid #e5e7eb;

            border-radius: 12px;

            padding: 18px;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                transform 0.25s ease;
        }


        .question-card:hover {
            border-color: #bfdbfe;

            box-shadow:
                0 5px 15px
                rgba(37, 99, 235, 0.06);

            transform: translateY(-1px);
        }


        .question-header {
            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 13px;
        }


        .question-number {
            width: 30px;
            height: 30px;

            flex-shrink: 0;

            background: #dbeafe;

            color: #2563eb;

            border-radius: 8px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 12px;

            font-weight: 700;
        }


        .question-header label {
            margin: 0;

            font-size: 13px;

            color: #334155;
        }


        /* ==========================================
           SUBMIT AREA
           ========================================== */

        .submit-area {
            margin-top: 30px;

            padding-top: 25px;

            border-top:
                1px solid #e5e7eb;

            text-align: center;
        }


        .submit-description {
            color: #64748b;

            font-size: 12px;

            margin-bottom: 15px;
        }


        button {
            width: 100%;

            padding: 14px 20px;

            border: none;

            border-radius: 10px;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );

            color: white;

            font-size: 15px;

            font-weight: 600;

            cursor: pointer;

            transition: all 0.25s ease;

            box-shadow:
                0 6px 16px
                rgba(37, 99, 235, 0.22);
        }


        button:hover {
            background:
                linear-gradient(
                    135deg,
                    #1d4ed8,
                    #1e40af
                );

            transform: translateY(-2px);

            box-shadow:
                0 9px 22px
                rgba(37, 99, 235, 0.30);
        }


        button:active {
            transform: translateY(0);
        }


        /* ==========================================
           FOOTER
           ========================================== */

        .footer {
            text-align: center;

            margin-top: 22px;

            color: #94a3b8;

            font-size: 11px;

            line-height: 1.7;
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


            .question-grid {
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
                    40px 15px 50px;
            }


            .page-header h1 {
                font-size: 29px;
            }


            .page-header p {
                font-size: 13px;
            }


            .form-container {
                padding: 22px 18px;

                border-radius: 15px;
            }


            .scale-list {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .question-grid {
                grid-template-columns: 1fr;
            }

        }


        /* ==========================================
           SMALL MOBILE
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
                    32px 12px 40px;
            }


            .page-header h1 {
                font-size: 26px;
            }


            .form-container {
                padding: 19px 15px;
            }


            .driver-box {
                padding: 15px;
            }


            .section-title h2 {
                font-size: 17px;
            }


            .scale-list {
                grid-template-columns: 1fr;
            }


            .question-card {
                padding: 15px;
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
           class="nav-button active">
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
            PENILAIAN DRIVER
        </div>

        <h1>
            Penilaian Perilaku Driver
        </h1>

        <p>
            Masukkan data dan berikan penilaian
            berdasarkan sembilan variabel untuk melakukan
            proses klasifikasi menggunakan Random Forest.
        </p>

    </div>


    <!-- ==========================================
         FORM
         ========================================== -->

    <div class="form-container">

        <form action="proses.php" method="POST">


            <!-- ======================================
                 DATA DRIVER
                 ====================================== -->

            <div class="section">

                <div class="section-title">

                    <div class="section-icon">
                        👤
                    </div>

                    <div>

                        <h2>
                            Data Responden
                        </h2>

                        <p>
                            Masukkan informasi Responden
                        </p>

                    </div>

                </div>


                <div class="driver-box">

                    <div class="form-group">

                        <label>
                            Nama Responden
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_driver"
                            placeholder="Masukkan nama driver"
                            required
                        >

                    </div>

                </div>

            </div>


            <!-- ======================================
                 SKALA PENILAIAN
                 ====================================== -->

            <div class="section">

                <div class="scale-info">

                    <span class="scale-info-title">
                        📊 Skala Penilaian
                    </span>


                    <div class="scale-list">

                        <div class="scale-item">
                            <strong>1</strong>
                            Sangat Buruk
                        </div>

                        <div class="scale-item">
                            <strong>2</strong>
                            Buruk
                        </div>

                        <div class="scale-item">
                            <strong>3</strong>
                            Cukup
                        </div>

                        <div class="scale-item">
                            <strong>4</strong>
                            Baik
                        </div>

                        <div class="scale-item">
                            <strong>5</strong>
                            Sangat Baik
                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================
                 PENILAIAN
                 ====================================== -->

            <div class="section">

                <div class="section-title">

                    <div class="section-icon">
                        📋
                    </div>

                    <div>

                        <h2>
                            Penilaian Perilaku Driver
                        </h2>

                        <p>
                            Pilih nilai untuk setiap variabel
                        </p>

                    </div>

                </div>


                <div class="question-grid">


                    <!-- 1 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                1
                            </div>

                            <label>
                                Kondisi Driver
                            </label>

                        </div>

                        <select
                            name="kondisi_driver"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 2 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                2
                            </div>

                            <label>
                                Ketepatan Waktu
                            </label>

                        </div>

                        <select
                            name="ketepatan_waktu"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 3 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                3
                            </div>

                            <label>
                                Sikap Driver
                            </label>

                        </div>

                        <select
                            name="sikap_driver"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 4 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                4
                            </div>

                            <label>
                                Kenyamanan Berkendara
                            </label>

                        </div>

                        <select
                            name="kenyamanan_berkendara"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 5 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                5
                            </div>

                            <label>
                                Komunikasi
                            </label>

                        </div>

                        <select
                            name="komunikasi"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 6 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                6
                            </div>

                            <label>
                                Harga
                            </label>

                        </div>

                        <select
                            name="harga"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 7 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                7
                            </div>

                            <label>
                                Keamanan Berkendara
                            </label>

                        </div>

                        <select
                            name="keamanan_berkendara"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 8 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                8
                            </div>

                            <label>
                                Aturan Berkendara
                            </label>

                        </div>

                        <select
                            name="aturan_berkendara"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                    <!-- 9 -->
                    <div class="question-card">

                        <div class="question-header">

                            <div class="question-number">
                                9
                            </div>

                            <label>
                                Kondisi Kendaraan
                            </label>

                        </div>

                        <select
                            name="kondisi_kendaraan"
                            required
                        >

                            <option value="">
                                Pilih nilai
                            </option>

                            <option value="1">
                                1 - Sangat Buruk
                            </option>

                            <option value="2">
                                2 - Buruk
                            </option>

                            <option value="3">
                                3 - Cukup
                            </option>

                            <option value="4">
                                4 - Baik
                            </option>

                            <option value="5">
                                5 - Sangat Baik
                            </option>

                        </select>

                    </div>


                </div>

            </div>


            <!-- ======================================
                 BUTTON
                 ====================================== -->

            <div class="submit-area">

                <p class="submit-description">
                    Pastikan seluruh penilaian telah diisi
                    sebelum melakukan klasifikasi.
                </p>

                <button type="submit">
                    🔍 &nbsp; Klasifikasi Driver
                </button>

            </div>


        </form>

    </div>


    <!-- ==========================================
         FOOTER
         ========================================== -->

    <div class="footer">

        Sistem Klasifikasi Perilaku Driver Ojek Mahasiswa

        <br>

        Menggunakan Metode Random Forest

    </div>


</main>


</body>

</html>