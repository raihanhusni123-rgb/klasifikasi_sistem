<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Klasifikasi Perilaku Driver Ojek</title>

    <style>
        /* =========================================================
           RESET & GLOBAL
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #dbeafe;

            --cyan: #06b6d4;
            --green: #10b981;

            --navy: #0f172a;
            --text: #334155;
            --muted: #64748b;

            --background: #f8fafc;
            --white: #ffffff;

            --border: #e2e8f0;

            --shadow-sm: 0 4px 15px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 15px 40px rgba(15, 23, 42, 0.09);
            --shadow-lg: 0 25px 70px rgba(37, 99, 235, 0.15);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }


        /* =========================================================
           NAVBAR
        ========================================================= */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;

            width: 100%;
            height: 76px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 7%;

            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background: linear-gradient(
                135deg,
                var(--primary),
                var(--cyan)
            );

            color: white;
            font-size: 21px;

            box-shadow:
                0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .logo-text h3 {
            color: var(--navy);
            font-size: 15px;
            line-height: 1.2;
        }

        .logo-text span {
            display: block;
            margin-top: 3px;

            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-menu a {
            position: relative;

            color: #475569;

            padding: 9px 13px;

            border-radius: 9px;

            font-size: 13px;
            font-weight: 600;

            transition: 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--primary);
            background: #eff6ff;
        }

        .nav-button {
            margin-left: 8px;

            color: white !important;

            background: linear-gradient(
                135deg,
                var(--primary),
                #3b82f6
            ) !important;

            padding: 10px 17px !important;

            box-shadow:
                0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .nav-button:hover {
            transform: translateY(-2px);
            box-shadow:
                0 12px 25px rgba(37, 99, 235, 0.3);
        }


        /* =========================================================
           HERO
        ========================================================= */

        .hero {
            position: relative;
            min-height: calc(100vh - 76px);

            display: flex;
            align-items: center;

            padding: 80px 7%;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 80% 20%,
                    rgba(37, 99, 235, 0.14),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 10% 80%,
                    rgba(6, 182, 212, 0.10),
                    transparent 28%
                ),
                linear-gradient(
                    135deg,
                    #eff6ff 0%,
                    #ffffff 55%,
                    #f8fafc 100%
                );
        }

        .hero::before {
            content: "";

            position: absolute;

            width: 350px;
            height: 350px;

            right: -140px;
            top: -140px;

            border-radius: 50%;

            border: 1px solid rgba(37, 99, 235, 0.08);
        }

        .hero::after {
            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            left: -100px;
            bottom: -100px;

            border-radius: 50%;

            background: rgba(6, 182, 212, 0.05);
        }

        .hero-container {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 1200px;

            margin: auto;

            display: grid;
            grid-template-columns: 1.05fr 0.95fr;

            align-items: center;

            gap: 70px;
        }

        .hero-content {
            max-width: 650px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 22px;

            padding: 8px 14px;

            border-radius: 50px;

            background: rgba(219, 234, 254, 0.85);

            border: 1px solid #bfdbfe;

            color: var(--primary);

            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .hero h1 {
            color: var(--navy);

            font-size: clamp(40px, 5vw, 58px);

            line-height: 1.08;

            letter-spacing: -1.5px;

            margin-bottom: 22px;
        }

        .hero h1 span {
            display: block;

            background:
                linear-gradient(
                    90deg,
                    var(--primary),
                    var(--cyan)
                );

            -webkit-background-clip: text;
            background-clip: text;

            color: transparent;
        }

        .hero-description {
            max-width: 580px;

            margin-bottom: 30px;

            color: var(--muted);

            font-size: 15px;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 12px;

            margin-bottom: 35px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            padding: 13px 21px;

            border-radius: 10px;

            font-size: 13px;
            font-weight: 700;

            transition: 0.3s ease;
        }

        .btn-primary {
            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    #3b82f6
                );

            box-shadow:
                0 10px 25px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);

            box-shadow:
                0 15px 30px rgba(37, 99, 235, 0.32);
        }

        .btn-secondary {
            color: var(--primary);

            background: white;

            border: 1px solid #dbeafe;
        }

        .btn-secondary:hover {
            background: #eff6ff;
            transform: translateY(-2px);
        }


        /* =========================================================
           HERO STATISTICS
        ========================================================= */

        .hero-stats {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .stat {
            display: flex;
            flex-direction: column;
        }

        .stat strong {
            color: var(--navy);
            font-size: 19px;
        }

        .stat span {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-divider {
            width: 1px;
            height: 35px;
            background: var(--border);
        }


        /* =========================================================
           HERO DASHBOARD CARD
        ========================================================= */

        .hero-visual {
            position: relative;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .visual-card {
            position: relative;

            width: 390px;

            padding: 28px;

            border-radius: 25px;

            background:
                rgba(255, 255, 255, 0.92);

            border: 1px solid rgba(255, 255, 255, 0.8);

            box-shadow: var(--shadow-lg);

            backdrop-filter: blur(15px);
        }

        .visual-card::before {
            content: "";

            position: absolute;

            width: 90px;
            height: 90px;

            right: -35px;
            top: -35px;

            border-radius: 50%;

            background: rgba(37, 99, 235, 0.08);
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 20px;
        }

        .dashboard-title h3 {
            color: var(--navy);
            font-size: 15px;
        }

        .dashboard-title span {
            color: var(--muted);
            font-size: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 6px 9px;

            border-radius: 50px;

            background: #ecfdf5;

            color: #059669;

            font-size: 9px;
            font-weight: 700;
        }

        .status-dot {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: var(--green);

            box-shadow:
                0 0 0 4px rgba(16, 185, 129, 0.12);
        }

        .bike-display {
            position: relative;

            height: 135px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 20px;

            border-radius: 18px;

            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #ecfeff
                );

            overflow: hidden;
        }

        .bike-display::before,
        .bike-display::after {
            content: "";

            position: absolute;

            border-radius: 50%;

            border: 1px solid rgba(37, 99, 235, 0.1);
        }

        .bike-display::before {
            width: 160px;
            height: 160px;
        }

        .bike-display::after {
            width: 100px;
            height: 100px;
        }

        .bike-icon {
            position: relative;
            z-index: 2;

            width: 82px;
            height: 82px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: white;

            font-size: 40px;

            box-shadow:
                0 10px 30px rgba(37, 99, 235, 0.12);
        }

        .analysis-item {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 12px 0;

            border-bottom: 1px solid #f1f5f9;
        }

        .analysis-item:last-of-type {
            border-bottom: none;
        }

        .analysis-left {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .analysis-icon {
            width: 28px;
            height: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: #eff6ff;

            font-size: 13px;
        }

        .analysis-left span {
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }

        .analysis-value {
            color: var(--primary);
            font-size: 12px;
        }

        .confidence {
            margin-top: 18px;

            padding: 15px;

            border-radius: 13px;

            background: var(--navy);

            color: white;
        }

        .confidence-top {
            display: flex;
            justify-content: space-between;

            margin-bottom: 8px;

            font-size: 10px;
        }

        .confidence-top strong {
            color: #93c5fd;
        }

        .progress {
            height: 6px;

            overflow: hidden;

            border-radius: 10px;

            background: #334155;
        }

        .progress span {
            display: block;

            width: 94%;

            height: 100%;

            border-radius: inherit;

            background:
                linear-gradient(
                    90deg,
                    var(--primary),
                    var(--cyan)
                );
        }


        /* =========================================================
           FEATURES
        ========================================================= */

        .features {
            padding: 95px 7%;

            background: white;
        }

        .section-title {
            max-width: 680px;

            margin: 0 auto 50px;

            text-align: center;
        }

        .section-label {
            display: inline-block;

            margin-bottom: 10px;

            color: var(--primary);

            font-size: 11px;
            font-weight: 800;

            letter-spacing: 1.5px;

            text-transform: uppercase;
        }

        .section-title h2 {
            margin-bottom: 12px;

            color: var(--navy);

            font-size: 32px;

            letter-spacing: -0.5px;
        }

        .section-title p {
            color: var(--muted);

            font-size: 14px;

            line-height: 1.8;
        }

        .feature-grid {
            max-width: 1100px;

            margin: auto;

            display: grid;
            grid-template-columns: repeat(3, 1fr);

            gap: 20px;
        }

        .feature-card {
            position: relative;

            padding: 28px;

            border: 1px solid var(--border);

            border-radius: 18px;

            background: white;

            transition: 0.35s ease;

            overflow: hidden;
        }

        .feature-card::after {
            content: "";

            position: absolute;

            width: 100px;
            height: 100px;

            right: -50px;
            bottom: -50px;

            border-radius: 50%;

            background: #eff6ff;

            transition: 0.35s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);

            border-color: #bfdbfe;

            box-shadow: var(--shadow-md);
        }

        .feature-card:hover::after {
            transform: scale(1.5);
        }

        .feature-number {
            position: absolute;

            top: 22px;
            right: 23px;

            color: #e2e8f0;

            font-size: 30px;
            font-weight: 800;
        }

        .feature-icon {
            position: relative;
            z-index: 2;

            width: 50px;
            height: 50px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 19px;

            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #ecfeff
                );

            font-size: 22px;
        }

        .feature-card h3 {
            position: relative;
            z-index: 2;

            margin-bottom: 9px;

            color: var(--navy);

            font-size: 17px;
        }

        .feature-card p {
            position: relative;
            z-index: 2;

            color: var(--muted);

            font-size: 13px;

            line-height: 1.8;
        }


        /* =========================================================
           PROCESS SECTION
        ========================================================= */

        .process {
            padding: 95px 7%;

            background:
                linear-gradient(
                    135deg,
                    #f8fafc,
                    #eff6ff
                );
        }

        .process-grid {
            max-width: 1050px;

            margin: auto;

            display: grid;
            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }

        .process-card {
            position: relative;

            padding: 24px;

            background: white;

            border: 1px solid var(--border);

            border-radius: 16px;

            box-shadow: var(--shadow-sm);
        }

        .process-card:not(:last-child)::after {
            content: "→";

            position: absolute;

            right: -18px;
            top: 50%;

            transform: translateY(-50%);

            color: #94a3b8;

            font-size: 20px;

            z-index: 3;
        }

        .process-number {
            width: 30px;
            height: 30px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 15px;

            border-radius: 9px;

            background: var(--navy);

            color: white;

            font-size: 11px;
            font-weight: 800;
        }

        .process-card h3 {
            margin-bottom: 7px;

            color: var(--navy);

            font-size: 14px;
        }

        .process-card p {
            color: var(--muted);

            font-size: 11px;

            line-height: 1.7;
        }


        /* =========================================================
           ABOUT / CTA
        ========================================================= */

        .about {
            padding: 95px 7%;

            background: white;
        }

        .about-container {
            position: relative;

            max-width: 1050px;

            margin: auto;

            padding: 55px 40px;

            text-align: center;

            border-radius: 25px;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a
                );

            box-shadow:
                0 25px 60px rgba(15, 23, 42, 0.18);
        }

        .about-container::before {
            content: "";

            position: absolute;

            width: 280px;
            height: 280px;

            right: -100px;
            top: -130px;

            border-radius: 50%;

            background: rgba(59, 130, 246, 0.18);
        }

        .about-container::after {
            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            left: -80px;
            bottom: -100px;

            border-radius: 50%;

            background: rgba(6, 182, 212, 0.12);
        }

        .about-container > * {
            position: relative;
            z-index: 2;
        }

        .about h2 {
            margin-bottom: 15px;

            color: white;

            font-size: 30px;
        }

        .about p {
            max-width: 720px;

            margin: auto auto 25px;

            color: #cbd5e1;

            font-size: 14px;

            line-height: 1.9;
        }

        .about .btn {
            background: white;
            color: var(--primary);
        }

        .about .btn:hover {
            background: #eff6ff;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        footer {
            padding: 28px 7%;

            text-align: center;

            background: #020617;

            color: #94a3b8;

            font-size: 11px;

            line-height: 1.8;
        }

        footer strong {
            color: white;

            font-size: 13px;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1000px) {

            .hero-container {
                grid-template-columns: 1fr;

                text-align: center;

                gap: 55px;
            }

            .hero-content {
                max-width: 700px;
                margin: auto;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons,
            .hero-stats {
                justify-content: center;
            }

            .hero-visual {
                margin-top: 10px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .process-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .process-card:not(:last-child)::after {
                display: none;
            }
        }


        @media (max-width: 750px) {

            .navbar {
                height: auto;

                padding: 14px 20px;

                flex-direction: column;

                gap: 14px;
            }

            .nav-menu {
                width: 100%;

                justify-content: center;

                flex-wrap: wrap;
            }

            .nav-menu a {
                font-size: 12px;

                padding: 7px 9px;
            }

            .nav-button {
                margin-left: 0;
            }

            .hero {
                min-height: auto;

                padding: 70px 20px 80px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .visual-card {
                width: 100%;
                max-width: 390px;
            }

            .features,
            .process,
            .about {
                padding-left: 20px;
                padding-right: 20px;
            }

            .feature-grid,
            .process-grid {
                grid-template-columns: 1fr;
            }
        }


        @media (max-width: 500px) {

            .hero h1 {
                font-size: 33px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-buttons {
                flex-direction: column;

                width: 100%;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .hero-stats {
                gap: 15px;
            }

            .stat strong {
                font-size: 16px;
            }

            .stat-divider {
                height: 28px;
            }

            .visual-card {
                padding: 20px;
            }

            .section-title h2 {
                font-size: 27px;
            }

            .about-container {
                padding: 40px 22px;
            }
        }

    </style>
</head>


<body>

<!-- =========================================================
     NAVBAR
========================================================= -->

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
                Machine Learning System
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

        <a href="form.php" class="nav-button">
            Mulai Klasifikasi
        </a>

    </div>

</nav>


<!-- =========================================================
     EVALUASI MODEL
========================================================= -->

<section class="features" id="evaluasi">

    <div class="section-title">

        <span class="section-label">
            Evaluasi Model
        </span>

        <h2>
            Hasil Evaluasi Random Forest
        </h2>

        <p>
            Evaluasi digunakan untuk mengetahui performa model
            Random Forest dalam melakukan klasifikasi perilaku
            driver ojek mahasiswa.
        </p>

    </div>


    <?php

    require_once __DIR__ . '/config.php';

    $query = mysqli_query($conn, "
        SELECT *
        FROM tbl_evaluasi_model
        ORDER BY id DESC
        LIMIT 1
    ");

    $evaluasi = null;

    if ($query && mysqli_num_rows($query) > 0) {
        $evaluasi = mysqli_fetch_assoc($query);
    }

    ?>


    <?php if ($evaluasi): ?>


    <!-- =====================================================
         METRIK EVALUASI
    ====================================================== -->

    <div class="feature-grid">


        <div class="feature-card">

            <span class="feature-number">
                01
            </span>

            <div class="feature-icon">
                🎯
            </div>

            <h3>
                Accuracy
            </h3>

            <p>
                Persentase data testing yang berhasil
                diklasifikasikan dengan benar oleh model.
            </p>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= number_format((float)$evaluasi['accuracy'], 2); ?>%
            </strong>

        </div>


        <div class="feature-card">

            <span class="feature-number">
                02
            </span>

            <div class="feature-icon">
                🎯
            </div>

            <h3>
                Precision
            </h3>

            <p>
                Menunjukkan ketepatan model ketika
                memberikan prediksi terhadap suatu kelas.
            </p>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= number_format((float)$evaluasi['precision_score'], 2); ?>%
            </strong>

        </div>


        <div class="feature-card">

            <span class="feature-number">
                03
            </span>

            <div class="feature-icon">
                📈
            </div>

            <h3>
                Recall
            </h3>

            <p>
                Menunjukkan kemampuan model dalam menemukan
                data yang termasuk ke dalam kelas sebenarnya.
            </p>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= number_format((float)$evaluasi['recall_score'], 2); ?>%
            </strong>

        </div>


        <div class="feature-card">

            <span class="feature-number">
                04
            </span>

            <div class="feature-icon">
                📊
            </div>

            <h3>
                F1-Score
            </h3>

            <p>
                Merupakan keseimbangan antara precision
                dan recall dalam mengevaluasi model.
            </p>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= number_format((float)$evaluasi['f1_score'], 2); ?>%
            </strong>

        </div>


    </div>


    <br><br>


    <!-- =====================================================
         DATA TRAINING & TESTING
    ====================================================== -->

    <div class="section-title">

        <span class="section-label">
            Dataset
        </span>

        <h2>
            Pembagian Data
        </h2>

    </div>


    <div class="feature-grid">


        <div class="feature-card">

            <div class="feature-icon">
                📚
            </div>

            <h3>
                Data Training
            </h3>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= (int)$evaluasi['train_data']; ?>
            </strong>

            <p>
                Data yang digunakan untuk melatih
                model Random Forest.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🧪
            </div>

            <h3>
                Data Testing
            </h3>

            <strong style="
                display:block;
                margin-top:15px;
                font-size:28px;
                color:var(--primary);
            ">
                <?= (int)$evaluasi['test_data']; ?>
            </strong>

            <p>
                Data yang digunakan untuk menguji
                performa model setelah proses training.
            </p>

        </div>


    </div>


    <br><br>


    <!-- =====================================================
         CONFUSION MATRIX
    ====================================================== -->

    <div class="section-title">

        <span class="section-label">
            Confusion Matrix
        </span>

        <h2>
            Hasil Confusion Matrix
        </h2>

        <p>
            Confusion matrix digunakan untuk melihat
            hasil klasifikasi antara data aktual dan
            hasil prediksi model.
        </p>

    </div>


    <div style="
        max-width:900px;
        margin:auto;
        overflow-x:auto;
    ">

        <table style="
            width:100%;
            border-collapse:collapse;
            background:white;
            border:1px solid var(--border);
            border-radius:15px;
            overflow:hidden;
            box-shadow:var(--shadow-sm);
        ">

            <thead>

                <tr>

                    <th style="
                        padding:16px;
                        border-bottom:1px solid var(--border);
                        text-align:left;
                    ">
                        Komponen
                    </th>

                    <th style="
                        padding:16px;
                        border-bottom:1px solid var(--border);
                        text-align:center;
                    ">
                        Nilai
                    </th>

                </tr>

            </thead>


            <tbody>

                <tr>

                    <td style="padding:15px;">
                        True Positive
                    </td>

                    <td style="
                        padding:15px;
                        text-align:center;
                    ">
                        <?= (int)$evaluasi['true_positive']; ?>
                    </td>

                </tr>


                <tr>

                    <td style="padding:15px;">
                        True Negative
                    </td>

                    <td style="
                        padding:15px;
                        text-align:center;
                    ">
                        <?= (int)$evaluasi['true_negative']; ?>
                    </td>

                </tr>


                <tr>

                    <td style="padding:15px;">
                        False Positive
                    </td>

                    <td style="
                        padding:15px;
                        text-align:center;
                    ">
                        <?= (int)$evaluasi['false_positive']; ?>
                    </td>

                </tr>


                <tr>

                    <td style="padding:15px;">
                        False Negative
                    </td>

                    <td style="
                        padding:15px;
                        text-align:center;
                    ">
                        <?= (int)$evaluasi['false_negative']; ?>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    <br><br>


    <!-- =====================================================
         KETERANGAN
    ====================================================== -->

    <div class="about">

        <div class="about-container">

            <h2>
                Keterangan Evaluasi
            </h2>

            <p>
                Model Random Forest telah dilatih menggunakan
                dataset penelitian dan selanjutnya diuji
                menggunakan data testing.
            </p>

            <p>
                Accuracy, Precision, Recall, dan F1-Score
                digunakan sebagai metrik untuk mengetahui
                performa model dalam melakukan klasifikasi.
            </p>

        </div>

    </div>


    <?php else: ?>


        <div style="
            max-width:700px;
            margin:40px auto;
            padding:30px;
            text-align:center;
            background:white;
            border:1px solid var(--border);
            border-radius:18px;
            box-shadow:var(--shadow-sm);
        ">

            <div style="font-size:40px;">
                📊
            </div>

            <h3 style="
                margin:15px 0 8px;
                color:var(--navy);
            ">
                Belum Ada Hasil Evaluasi
            </h3>

            <p style="
                color:var(--muted);
            ">
                Silakan lakukan proses pelatihan dan evaluasi
                model terlebih dahulu.
            </p>

        </div>


    <?php endif; ?>

</section>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer>

    <strong>
        Klasifikasi Perilaku Driver Ojek Online
    </strong>

    <br>

    Menggunakan Metode Random Forest

    <br><br>

    © 2026 — Sistem Informasi Klasifikasi Driver

</footer>


</body>

</html>