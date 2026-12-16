<?php
$stats = getDashboardStats();
?>

<style>
    /* =========================
       HERO DASHBOARD
       ========================= */

    .dashboard-hero {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        color: white;
        padding: 35px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .dashboard-hero h1 {
        margin: 0 0 10px;
        font-size: 30px;
    }

    .dashboard-hero p {
        margin: 0;
        font-size: 15px;
        opacity: 0.92;
        line-height: 1.6;
    }


    /* =========================
       MENU BOX
       ========================= */

    .dashboard-menu {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .dashboard-box {
        display: block;
        text-decoration: none;
        color: inherit;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 25px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }

    .dashboard-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.10);
        border-color: #2563eb;
    }

    .dashboard-box .box-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .dashboard-box h3 {
        margin: 0 0 7px;
        font-size: 18px;
    }

    .dashboard-box p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.5;
    }

    .box-arrow {
        margin-top: 15px;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================
       STATISTIK
       ========================= */

    .dashboard-section-title {
        margin-bottom: 15px;
    }

    .dashboard-section-title h2 {
        margin: 0;
        font-size: 21px;
    }

    .dashboard-section-title p {
        margin: 5px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }

    .stat-card h3 {
        margin: 0 0 10px;
        color: #6b7280;
        font-size: 14px;
        font-weight: 500;
    }

    .stat-card .value {
        font-size: 28px;
        font-weight: 700;
    }


    /* =========================
       RINGKASAN
       ========================= */

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }

    .card-title {
        margin-top: 0;
        margin-bottom: 15px;
    }

    .card p {
        color: #4b5563;
        line-height: 1.7;
    }


    /* =========================
       TABLE
       ========================= */

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 14px;
    }

    th {
        background: #f8fafc;
        font-weight: 600;
    }
    /* =====================================================
   WELCOME SECTION
   ===================================================== */

.welcome-section {
    display: grid;
    grid-template-columns: 1fr 330px;
    gap: 25px;
    margin-bottom: 35px;
}


/* =========================
   BAGIAN UTAMA
   ========================= */

.welcome-content {
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        135deg,
        #1e3a8a,
        #2563eb
    );

    color: white;

    border-radius: 18px;
    padding: 42px;

    min-height: 330px;

    box-shadow:
        0 10px 30px rgba(37, 99, 235, 0.18);
}

.welcome-content::after {
    content: "";

    position: absolute;

    width: 250px;
    height: 250px;

    border: 35px solid rgba(255,255,255,0.06);

    border-radius: 50%;

    right: -80px;
    bottom: -100px;
}

.welcome-badge {
    display: inline-block;

    background: rgba(255,255,255,0.14);

    padding: 7px 13px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 600;

    letter-spacing: 0.5px;

    margin-bottom: 18px;
}

.welcome-content h1 {
    position: relative;
    z-index: 2;

    margin: 0 0 15px;

    font-size: 32px;

    line-height: 1.2;
}

.welcome-content p {
    position: relative;
    z-index: 2;

    max-width: 680px;

    margin: 0;

    color: rgba(255,255,255,0.9);

    font-size: 14px;

    line-height: 1.7;
}


/* =========================
   BUTTON
   ========================= */

.welcome-buttons {
    position: relative;
    z-index: 5;

    display: flex;

    gap: 12px;

    margin-top: 25px;
}

.welcome-button {
    display: inline-block;

    padding: 11px 18px;

    border-radius: 9px;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition: 0.2s;
}

.welcome-button.primary {
    background: white;
    color: #1e3a8a;
}

.welcome-button.primary:hover {
    transform: translateY(-2px);
}

.welcome-button.secondary {
    background: rgba(255,255,255,0.12);

    color: white;

    border: 1px solid rgba(255,255,255,0.25);
}

.welcome-button.secondary:hover {
    background: rgba(255,255,255,0.2);
}


/* =========================
   INFO CARD
   ========================= */

.welcome-info {
    background: white;

    border: 1px solid #e5e7eb;

    border-radius: 18px;

    padding: 28px;

    box-shadow:
        0 6px 20px rgba(0,0,0,0.05);
}

.info-icon {
    width: 52px;
    height: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #eff6ff;

    border-radius: 13px;

    font-size: 25px;

    margin-bottom: 15px;
}

.welcome-info h3 {
    margin: 0 0 8px;

    font-size: 20px;
}

.welcome-info p {
    margin: 0;

    color: #6b7280;

    font-size: 13px;

    line-height: 1.6;
}

.info-divider {
    height: 1px;

    background: #e5e7eb;

    margin: 20px 0;
}

.info-item {
    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 8px 0;

    font-size: 13px;
}

.info-item span {
    color: #6b7280;
}

.info-item strong {
    font-size: 16px;
}


/* =========================
   RESPONSIVE
   ========================= */

@media (max-width: 900px) {

    .welcome-section {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 600px) {

    .welcome-content {
        padding: 28px;
    }

    .welcome-content h1 {
        font-size: 25px;
    }

    .welcome-buttons {
        flex-direction: column;
    }

    .welcome-button {
        text-align: center;
    }

}


    /* =========================
       RESPONSIVE
       ========================= */

    @media (max-width: 1000px) {

        .dashboard-menu {
            grid-template-columns: repeat(2, 1fr);
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {

        .dashboard-hero {
            padding: 25px;
        }

        .dashboard-hero h1 {
            font-size: 24px;
        }

        .dashboard-menu {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- =====================================================
     WELCOME / HERO SECTION
     ===================================================== -->

<div class="welcome-section">

    <div class="welcome-content">

        <span class="welcome-badge">
            SISTEM INFORMASI KLASIFIKASI
        </span>

        <h1>
            Klasifikasi Perilaku<br>
            Driver Ojek Mahasiswa
        </h1>

        <p>
            Selamat datang di sistem klasifikasi perilaku driver
            ojek mahasiswa Universitas Malikussaleh.
            Sistem ini menggunakan metode
            <i>Random Forest</i> untuk mengolah data kuesioner
            dan menghasilkan klasifikasi perilaku driver.
        </p>

        <div class="welcome-buttons">

            <a href="index.php?page=kuesioner"
               class="welcome-button primary">
                Mulai Kuesioner →
            </a>

            <a href="index.php?page=dataset"
               class="welcome-button secondary">
                Lihat Dataset
            </a>

        </div>

    </div>


    <div class="welcome-info">

        <div class="info-icon">
            🌳
        </div>

        <h3>
            Random Forest
        </h3>

        <p>
            Metode pembelajaran mesin yang digunakan
            untuk melakukan klasifikasi berdasarkan
            data kuesioner.
        </p>

        <div class="info-divider"></div>

        <div class="info-item">
            <span>Data</span>
            <strong><?= $stats['total_data']; ?></strong>
        </div>

        <div class="info-item">
            <span>Kelas</span>
            <strong>3</strong>
        </div>

        <div class="info-item">
            <span>Fitur</span>
            <strong>9</strong>
        </div>

    </div>

</div>


<div class="dashboard-menu">

    <!-- KUESIONER -->

    <a href="index.php?page=kuesioner" class="dashboard-box">

        <div class="box-icon">
            📝
        </div>

        <h3>Kuesioner</h3>

        <p>
            Mengisi dan mengelola data kuesioner
            penilaian perilaku driver.
        </p>

        <div class="box-arrow">
            Buka Kuesioner →
        </div>

    </a>


    <!-- DATASET -->

    <a href="index.php?page=dataset" class="dashboard-box">

        <div class="box-icon">
            📊
        </div>

        <h3>Dataset</h3>

        <p>
            Melihat dataset, data latih,
            dan data uji yang digunakan sistem.
        </p>

        <div class="box-arrow">
            Buka Dataset →
        </div>

    </a>


    <!-- KLASIFIKASI -->

    <a href="index.php?page=dataset_testing" class="dashboard-box">

        <div class="box-icon">
            🌳
        </div>

        <h3>Klasifikasi</h3>

        <p>
            Melakukan klasifikasi perilaku driver
            menggunakan model Random Forest.
        </p>

        <div class="box-arrow">
            Buka Klasifikasi →
        </div>

    </a>


    <!-- HASIL -->

    <a href="index.php?page=hasil" class="dashboard-box">

        <div class="box-icon">
            📋
        </div>

        <h3>Hasil Klasifikasi</h3>

        <p>
            Melihat hasil klasifikasi perilaku
            driver yang telah dilakukan.
        </p>

        <div class="box-arrow">
            Lihat Hasil →
        </div>

    </a>


    <!-- EVALUASI -->

    <a href="index.php?page=evaluasi" class="dashboard-box">

        <div class="box-icon">
            📈
        </div>

        <h3>Evaluasi Model</h3>

        <p>
            Melihat performa model berdasarkan
            Accuracy, Precision, Recall, dan F1-Score.
        </p>

        <div class="box-arrow">
            Buka Evaluasi →
        </div>

    </a>


    <!-- LAPORAN -->

    <a href="index.php?page=laporan" class="dashboard-box">

        <div class="box-icon">
            📄
        </div>

        <h3>Laporan</h3>

        <p>
            Melihat dan mengakses laporan hasil
            klasifikasi dan evaluasi sistem.
        </p>

        <div class="box-arrow">
            Buka Laporan →
        </div>

    </a>

</div>