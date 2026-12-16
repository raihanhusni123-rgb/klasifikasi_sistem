<?php

session_start();

/* =========================================================
   CEK HASIL KLASIFIKASI
   ========================================================= */

if (!isset($_SESSION["hasil_klasifikasi"])) {
    header("Location: index.php");
    exit;
}


/* =========================================================
   AMBIL DATA SESSION
   ========================================================= */

$nama_driver = $_SESSION["nama_driver"] ?? "-";

$data = $_SESSION["data_input"] ?? [];

$hasil = $_SESSION["hasil_klasifikasi"] ?? "-";

$confidence = $_SESSION["confidence"] ?? 0;


/* =========================================================
   DATA VARIABEL
   ========================================================= */

$variabel = [
    "Kondisi Driver" => $data["kondisi_driver"] ?? 0,
    "Ketepatan Waktu" => $data["ketepatan_waktu"] ?? 0,
    "Sikap Driver" => $data["sikap_driver"] ?? 0,
    "Kenyamanan Berkendara" => $data["kenyamanan_berkendara"] ?? 0,
    "Komunikasi" => $data["komunikasi"] ?? 0,
    "Harga" => $data["harga"] ?? 0,
    "Keamanan Berkendara" => $data["keamanan_berkendara"] ?? 0,
    "Aturan Berkendara" => $data["aturan_berkendara"] ?? 0,
    "Kondisi Kendaraan" => $data["kondisi_kendaraan"] ?? 0
];


/* =========================================================
   ICON VARIABEL
   ========================================================= */

$icon = [
    "Kondisi Driver" => "👤",
    "Ketepatan Waktu" => "⏱",
    "Sikap Driver" => "★",
    "Kenyamanan Berkendara" => "⌁",
    "Komunikasi" => "☏",
    "Harga" => "Rp",
    "Keamanan Berkendara" => "✓",
    "Aturan Berkendara" => "⚖",
    "Kondisi Kendaraan" => "🚘"
];


/* =========================================================
   BATAS NILAI
   ========================================================= */

$confidence = floatval($confidence);

if ($confidence < 0) {
    $confidence = 0;
}

if ($confidence > 100) {
    $confidence = 100;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Hasil Klasifikasi Driver
    </title>


    <style>

        /* =====================================================
           RESET
           ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;

            font-family:
                "Segoe UI",
                Arial,
                sans-serif;
        }


        /* =====================================================
           BODY
           ===================================================== */

        body {

            min-height: 100vh;

            background:
                linear-gradient(
                    135deg,
                    #eef4ff 0%,
                    #f8fbff 45%,
                    #eef6ff 100%
                );

            color: #1f2937;

            padding: 35px 20px 60px;
        }


        /* =====================================================
           CONTAINER
           ===================================================== */

        .page {

            width: 100%;

            max-width: 1100px;

            margin: auto;
        }


        /* =====================================================
           TOP BAR
           ===================================================== */

        .topbar {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 28px;
        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;
        }


        .brand-icon {

            width: 45px;

            height: 45px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );

            color: white;

            font-size: 20px;

            font-weight: 800;

            box-shadow:
                0 8px 18px
                rgba(37, 99, 235, .20);
        }


        .brand-text h1 {

            font-size: 19px;

            color: #1e3a8a;

            font-weight: 800;
        }


        .brand-text span {

            display: block;

            margin-top: 2px;

            color: #64748b;

            font-size: 12px;
        }


        .status {

            display: flex;

            align-items: center;

            gap: 8px;

            background: white;

            border: 1px solid #dbeafe;

            padding: 9px 15px;

            border-radius: 30px;

            color: #16a34a;

            font-size: 12px;

            font-weight: 700;
        }


        .status-dot {

            width: 8px;

            height: 8px;

            background: #16a34a;

            border-radius: 50%;
        }


        /* =====================================================
           HERO RESULT
           ===================================================== */

        .result-hero {

            display: grid;

            grid-template-columns:
                1.4fr .6fr;

            gap: 20px;

            margin-bottom: 25px;
        }


        /* =====================================================
           RESULT CARD
           ===================================================== */

        .result-card {

            position: relative;

            overflow: hidden;

            min-height: 255px;

            padding: 35px;

            border-radius: 24px;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );

            color: white;

            box-shadow:
                0 18px 40px
                rgba(37, 99, 235, .22);
        }


        .result-card::before {

            content: "";

            position: absolute;

            width: 260px;

            height: 260px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.07);

            right: -100px;

            top: -120px;
        }


        .result-card::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.05);

            left: -70px;

            bottom: -100px;
        }


        .result-label {

            position: relative;

            z-index: 2;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 1.5px;

            color:
                rgba(255,255,255,.72);

            margin-bottom: 14px;
        }


        .result-title {

            position: relative;

            z-index: 2;

            font-size: 48px;

            line-height: 1;

            font-weight: 900;

            margin-bottom: 18px;
        }


        .result-description {

            position: relative;

            z-index: 2;

            max-width: 520px;

            font-size: 14px;

            line-height: 1.7;

            color:
                rgba(255,255,255,.82);
        }


        /* =====================================================
           CONFIDENCE CARD
           ===================================================== */

        .confidence-card {

            background: white;

            border-radius: 24px;

            border: 1px solid #dbeafe;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            padding: 25px;

            box-shadow:
                0 12px 30px
                rgba(15,23,42,.07);
        }


        .confidence-title {

            color: #64748b;

            font-size: 12px;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: 1px;

            margin-bottom: 18px;
        }


        /* =====================================================
           CONFIDENCE CIRCLE
           ===================================================== */

        .confidence-circle {

            --value: <?php echo $confidence; ?>;

            width: 145px;

            height: 145px;

            border-radius: 50%;

            background:
                conic-gradient(
                    #16a34a
                    calc(var(--value) * 1%),
                    #dcfce7
                    0
                );

            display: flex;

            align-items: center;

            justify-content: center;

            position: relative;
        }


        .confidence-circle::before {

            content: "";

            position: absolute;

            width: 112px;

            height: 112px;

            border-radius: 50%;

            background: white;
        }


        .confidence-number {

            position: relative;

            z-index: 2;

            color: #16a34a;

            font-size: 28px;

            font-weight: 900;
        }


        /* =====================================================
           DRIVER PROFILE
           ===================================================== */

        .profile {

            background: white;

            border-radius: 20px;

            padding: 20px 25px;

            border: 1px solid #e2e8f0;

            display: flex;

            align-items: center;

            gap: 18px;

            margin-bottom: 30px;

            box-shadow:
                0 8px 22px
                rgba(15,23,42,.05);
        }


        .profile-avatar {

            width: 55px;

            height: 55px;

            border-radius: 16px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #eff6ff;

            color: #2563eb;

            font-size: 23px;

            font-weight: 800;
        }


        .profile-info {

            flex: 1;
        }


        .profile-info span {

            display: block;

            color: #94a3b8;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: .8px;

            margin-bottom: 4px;
        }


        .profile-info strong {

            color: #1e3a8a;

            font-size: 18px;
        }


        .profile-badge {

            background: #eff6ff;

            color: #2563eb;

            border-radius: 20px;

            padding: 8px 14px;

            font-size: 11px;

            font-weight: 700;
        }


        /* =====================================================
           SECTION HEADER
           ===================================================== */

        .section-header {

            display: flex;

            justify-content: space-between;

            align-items: end;

            margin-bottom: 16px;
        }


        .section-header h2 {

            color: #1e3a8a;

            font-size: 20px;

            font-weight: 800;
        }


        .section-header p {

            color: #64748b;

            font-size: 12px;

            margin-top: 4px;
        }


        .scale {

            color: #64748b;

            font-size: 11px;

            background: white;

            padding: 7px 12px;

            border-radius: 20px;

            border: 1px solid #e2e8f0;
        }


        /* =====================================================
           VARIABLE GRID
           ===================================================== */

        .variable-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 16px;

            margin-bottom: 30px;
        }


        /* =====================================================
           VARIABLE CARD
           ===================================================== */

        .variable-card {

            background: white;

            border-radius: 18px;

            border: 1px solid #e2e8f0;

            padding: 20px;

            min-height: 145px;

            position: relative;

            overflow: hidden;

            transition: .3s ease;
        }


        .variable-card:hover {

            transform: translateY(-5px);

            border-color: #bfdbfe;

            box-shadow:
                0 14px 30px
                rgba(37,99,235,.10);
        }


        .variable-top {

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            margin-bottom: 15px;
        }


        .variable-icon {

            width: 40px;

            height: 40px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #eff6ff;

            color: #2563eb;

            font-size: 15px;

            font-weight: 800;
        }


        .variable-number {

            color: #cbd5e1;

            font-size: 12px;

            font-weight: 800;
        }


        .variable-name {

            color: #334155;

            font-size: 13px;

            font-weight: 700;

            min-height: 34px;

            margin-bottom: 10px;
        }


        .variable-value {

            display: flex;

            justify-content: space-between;

            align-items: center;
        }


        .value-number {

            color: #2563eb;

            font-size: 25px;

            font-weight: 900;
        }


        /* =====================================================
           SCORE DOTS
           ===================================================== */

        .score {

            display: flex;

            gap: 4px;
        }


        .score span {

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background: #dbeafe;
        }


        .score span.active {

            background: #2563eb;

            box-shadow:
                0 0 0 2px #dbeafe;
        }


        /* =====================================================
           FOOTER ACTION
           ===================================================== */

        .bottom-action {

            display: flex;

            justify-content: space-between;

            align-items: center;

            background: white;

            border: 1px solid #dbeafe;

            border-radius: 18px;

            padding: 18px 22px;

            box-shadow:
                0 8px 20px
                rgba(15,23,42,.04);
        }


        .bottom-text strong {

            display: block;

            color: #1e3a8a;

            font-size: 14px;

            margin-bottom: 3px;
        }


        .bottom-text span {

            color: #64748b;

            font-size: 11px;
        }


        .back-button {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #2563eb;

            color: white;

            text-decoration: none;

            padding: 11px 19px;

            border-radius: 10px;

            font-size: 13px;

            font-weight: 700;

            transition: .25s ease;

            box-shadow:
                0 6px 15px
                rgba(37,99,235,.20);
        }


        .back-button:hover {

            background: #1d4ed8;

            transform: translateY(-2px);
        }


        /* =====================================================
           RESPONSIVE TABLET
           ===================================================== */

        @media (max-width: 850px) {

            body {
                padding: 25px 15px 40px;
            }


            .result-hero {

                grid-template-columns: 1fr;
            }


            .confidence-card {

                min-height: 220px;
            }


            .variable-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }


        /* =====================================================
           RESPONSIVE MOBILE
           ===================================================== */

        @media (max-width: 550px) {

            body {
                padding: 15px 10px 30px;
            }


            .topbar {

                align-items: flex-start;

                gap: 10px;
            }


            .brand-text h1 {

                font-size: 16px;
            }


            .brand-text span {

                font-size: 10px;
            }


            .brand-icon {

                width: 40px;

                height: 40px;
            }


            .status {

                padding: 7px 10px;

                font-size: 10px;
            }


            .result-card {

                min-height: 220px;

                padding: 27px 22px;
            }


            .result-title {

                font-size: 40px;
            }


            .result-description {

                font-size: 12px;
            }


            .confidence-card {

                min-height: 230px;
            }


            .profile {

                padding: 16px;

                gap: 12px;
            }


            .profile-avatar {

                width: 45px;

                height: 45px;

                font-size: 18px;
            }


            .profile-info strong {

                font-size: 15px;
            }


            .profile-badge {

                display: none;
            }


            .section-header {

                align-items: flex-start;

                flex-direction: column;

                gap: 8px;
            }


            .variable-grid {

                grid-template-columns: 1fr;

                gap: 12px;
            }


            .variable-card {

                min-height: 125px;
            }


            .bottom-action {

                flex-direction: column;

                align-items: stretch;

                gap: 15px;
            }


            .back-button {

                justify-content: center;
            }
        }

    </style>

</head>


<body>


<div class="page">


    <!-- =====================================================
         TOP BAR
         ===================================================== -->

    <div class="topbar">

        <div class="brand">

            <div class="brand-icon">
                RF
            </div>

            <div class="brand-text">

                <h1>
                    Klasifikasi Driver
                </h1>

                <span>
                    Random Forest Analysis
                </span>

            </div>

        </div>


        <div class="status">

            <span class="status-dot"></span>

            Analisis Selesai

        </div>

    </div>


    <!-- =====================================================
         HASIL UTAMA
         ===================================================== -->

    <div class="result-hero">


        <!-- HASIL -->

        <div class="result-card">

            <div class="result-label">
                Hasil Klasifikasi
            </div>


            <div class="result-title">

                <?php
                echo htmlspecialchars($hasil);
                ?>

            </div>


            <div class="result-description">

                Berdasarkan sembilan variabel penilaian
                yang diberikan, model Random Forest
                menghasilkan klasifikasi perilaku driver
                seperti yang ditampilkan di atas.

            </div>

        </div>


        <!-- CONFIDENCE -->

        <div class="confidence-card">

            <div class="confidence-title">
                Tingkat Keyakinan Model
            </div>


            <div class="confidence-circle">

                <div class="confidence-number">

                    <?php
                    echo number_format(
                        $confidence,
                        1
                    );
                    ?>%

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         PROFIL DRIVER
         ===================================================== -->

    <div class="profile">

        <div class="profile-avatar">
            👤
        </div>


        <div class="profile-info">

            <span>
                Nama Responden
            </span>

            <strong>
                <?php
                echo htmlspecialchars(
                    $nama_driver
                );
                ?>
            </strong>

        </div>


        <div class="profile-badge">
            DATA KUESIONER
        </div>

    </div>


    <!-- =====================================================
         VARIABEL
         ===================================================== -->

    <div class="section-header">

        <div>

            <h2>
                Ringkasan Penilaian
            </h2>

            <p>
                Nilai yang digunakan sebagai input
                model Random Forest
            </p>

        </div>


        <div class="scale">
            Skala 1 — 5
        </div>

    </div>


    <!-- =====================================================
         GRID 9 VARIABEL
         ===================================================== -->

    <div class="variable-grid">


        <?php

        $no = 1;

        foreach ($variabel as $nama => $nilai):

            $nilai = intval($nilai);

            if ($nilai < 0) {
                $nilai = 0;
            }

            if ($nilai > 5) {
                $nilai = 5;
            }

        ?>


            <div class="variable-card">


                <div class="variable-top">

                    <div class="variable-icon">

                        <?php
                        echo $icon[$nama] ?? "•";
                        ?>

                    </div>


                    <div class="variable-number">

                        0<?php echo $no; ?>

                    </div>

                </div>


                <div class="variable-name">

                    <?php
                    echo htmlspecialchars($nama);
                    ?>

                </div>


                <div class="variable-value">


                    <div class="value-number">

                        <?php
                        echo $nilai;
                        ?>

                    </div>


                    <div class="score">

                        <?php

                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= $nilai) {

                                echo "<span class='active'></span>";

                            } else {

                                echo "<span></span>";

                            }

                        }

                        ?>

                    </div>


                </div>


            </div>


        <?php

            $no++;

        endforeach;

        ?>


    </div>


    <!-- =====================================================
         BOTTOM ACTION
         ===================================================== -->

    <div class="bottom-action">


        <div class="bottom-text">

            <strong>
                Analisis berhasil dilakukan
            </strong>

            <span>
                Hasil klasifikasi berasal dari model
                Random Forest yang telah dilatih.
            </span>

        </div>


        <a
            href="index.php?page=kuesioner"
            class="back-button"
        >

            ← Kembali ke Dashboard

        </a>


    </div>


</div>


</body>

</html>