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
     HERO
========================================================= -->

<section class="hero">

    <div class="hero-container">


        <div class="hero-content">

            <div class="badge">
                🌐 SISTEM KLASIFIKASI BERBASIS MACHINE LEARNING
            </div>


            <h1>

                Klasifikasi Perilaku

                <span>
                    Driver Ojek Online
                </span>

            </h1>


            <p class="hero-description">

                Sistem yang membantu melakukan klasifikasi
                perilaku driver ojek online berdasarkan
                sembilan variabel penilaian menggunakan
                metode <i>Random Forest</i>.

            </p>


            <div class="hero-buttons">

                <a href="form.php"
                   class="btn btn-primary">

                    🔍 Mulai Klasifikasi

                </a>


                <a href="metode.php"
                   class="btn btn-secondary">

                    Pelajari Metode →

                </a>

            </div>


            <div class="hero-stats">

                <div class="stat">

                    <strong>9</strong>

                    <span>
                        Variabel Penilaian
                    </span>

                </div>


                <div class="stat-divider"></div>


                <div class="stat">

                    <strong>1–5</strong>

                    <span>
                        Skala Likert
                    </span>

                </div>


                <div class="stat-divider"></div>


                <div class="stat">

                    <strong>RF</strong>

                    <span>
                        Algoritma Model
                    </span>

                </div>

            </div>

        </div>



        <!-- =====================================================
             DASHBOARD VISUAL
        ====================================================== -->

        <div class="hero-visual">

            <div class="visual-card">


                <div class="dashboard-header">

                    <div class="dashboard-title">

                        <h3>
                            Analisis Perilaku Driver
                        </h3>

                        <span>
                            Live classification preview
                        </span>

                    </div>


                    <div class="status">

                        <span class="status-dot"></span>

                        MODEL AKTIF

                    </div>

                </div>



                <div class="bike-display">

                    <div class="bike-icon">
                        🏍️
                    </div>

                </div>



                <div class="analysis-item">

                    <div class="analysis-left">

                        <div class="analysis-icon">
                            👤
                        </div>

                        <span>
                            Kondisi Driver
                        </span>

                    </div>

                    <strong class="analysis-value">
                        1 – 5
                    </strong>

                </div>



                <div class="analysis-item">

                    <div class="analysis-left">

                        <div class="analysis-icon">
                            ⏱️
                        </div>

                        <span>
                            Ketepatan Waktu
                        </span>

                    </div>

                    <strong class="analysis-value">
                        1 – 5
                    </strong>

                </div>



                <div class="analysis-item">

                    <div class="analysis-left">

                        <div class="analysis-icon">
                            🛡️
                        </div>

                        <span>
                            Keamanan
                        </span>

                    </div>

                    <strong class="analysis-value">
                        1 – 5
                    </strong>

                </div>



                <div class="analysis-item">

                    <div class="analysis-left">

                        <div class="analysis-icon">
                            🌳
                        </div>

                        <span>
                            Random Forest
                        </span>

                    </div>

                    <strong style="color:#10b981;">
                        ✓ Aktif
                    </strong>

                </div>



                <div class="confidence">

                    <div class="confidence-top">

                        <span>
                            Model Confidence
                        </span>

                        <strong>
                            94%
                        </strong>

                    </div>

                    <div class="progress">
                        <span></span>
                    </div>

                </div>


            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     FITUR
========================================================= -->

<section class="features"
         id="klasifikasi">


    <div class="section-title">

        <span class="section-label">
            Fitur Utama
        </span>

        <h2>
            Sistem Klasifikasi
        </h2>

        <p>

            Masukkan penilaian terhadap driver berdasarkan
            sembilan variabel yang tersedia untuk memperoleh
            hasil klasifikasi perilaku.

        </p>

    </div>



    <div class="feature-grid">


        <div class="feature-card">

            <span class="feature-number">
                01
            </span>

            <div class="feature-icon">
                📋
            </div>

            <h3>
                Penilaian Driver
            </h3>

            <p>

                Melakukan penilaian driver menggunakan
                skala Likert 1 sampai 5 pada setiap
                variabel.

            </p>

        </div>



        <div class="feature-card">

            <span class="feature-number">
                02
            </span>

            <div class="feature-icon">
                🌳
            </div>

            <h3>
                Random Forest
            </h3>

            <p>

                Data penilaian diproses menggunakan
                algoritma Random Forest untuk menghasilkan
                klasifikasi perilaku driver.

            </p>

        </div>



        <div class="feature-card">

            <span class="feature-number">
                03
            </span>

            <div class="feature-icon">
                📊
            </div>

            <h3>
                Hasil Klasifikasi
            </h3>

            <p>

                Sistem memberikan hasil klasifikasi
                beserta tingkat confidence dari prediksi
                yang dihasilkan model.

            </p>

        </div>


    </div>



    <div style="
        text-align:center;
        margin-top:45px;
    ">

        <a href="form.php"
           class="btn btn-primary">

            Mulai Penilaian Driver →

        </a>

    </div>


</section>



<!-- =========================================================
     CARA KERJA SISTEM
========================================================= -->

<section class="process">

    <div class="section-title">

        <span class="section-label">
            Workflow
        </span>

        <h2>
            Bagaimana Sistem Bekerja?
        </h2>

        <p>

            Proses klasifikasi dilakukan melalui beberapa
            tahapan hingga sistem menghasilkan prediksi
            perilaku driver.

        </p>

    </div>



    <div class="process-grid">


        <div class="process-card">

            <div class="process-number">
                01
            </div>

            <h3>
                Input Data
            </h3>

            <p>
                Masukkan nilai penilaian driver
                berdasarkan variabel yang tersedia.
            </p>

        </div>



        <div class="process-card">

            <div class="process-number">
                02
            </div>

            <h3>
                Proses Model
            </h3>

            <p>
                Data diproses menggunakan algoritma
                Random Forest.
            </p>

        </div>



        <div class="process-card">

            <div class="process-number">
                03
            </div>

            <h3>
                Prediksi
            </h3>

            <p>
                Model menentukan kategori perilaku
                berdasarkan data input.
            </p>

        </div>



        <div class="process-card">

            <div class="process-number">
                04
            </div>

            <h3>
                Hasil
            </h3>

            <p>
                Sistem menampilkan kategori dan
                confidence hasil klasifikasi.
            </p>

        </div>


    </div>

</section>



<!-- =========================================================
     ABOUT / CTA
========================================================= -->

<section class="about">

    <div class="about-container">

        <h2>
            Siap Melakukan Klasifikasi?
        </h2>

        <p>

            Gunakan sistem untuk melakukan penilaian
            dan memperoleh hasil klasifikasi perilaku
            driver berdasarkan model Random Forest.

        </p>

        <a href="form.php"
           class="btn">

            🔍 Mulai Klasifikasi Sekarang

        </a>

    </div>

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