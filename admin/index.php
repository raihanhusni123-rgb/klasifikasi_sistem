<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/lib/database.php';


/*
|--------------------------------------------------------------------------
| MENENTUKAN HALAMAN
|--------------------------------------------------------------------------
*/

$page = $_GET['page'] ?? 'dashboard';


/*
|--------------------------------------------------------------------------
| HALAMAN YANG DIIZINKAN
|--------------------------------------------------------------------------
*/

$allowedPages = [
    'dashboard',
    'kuesioner',
    'hasil',
    'dataset',
    'dataset_testing',
    'klasifikasi',
    'evaluasi',
    'laporan',
    'training',
    'detail_evaluasi'
];


if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}


/*
|--------------------------------------------------------------------------
| JUDUL HALAMAN
|--------------------------------------------------------------------------
*/

$pageTitle = ucwords(
    str_replace('_', ' ', $page)
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        <?= htmlspecialchars($pageTitle); ?>
        -
        <?= htmlspecialchars($config['web']['title']); ?>
    </title>

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <!-- CSS -->
    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>


<body>

<div class="app">


    <!-- =====================================================
         SIDEBAR
         ===================================================== -->

    <aside class="sidebar">


        <!-- BRAND -->

        <div class="brand">

            <div class="brand-icon">
                RF
            </div>

            <div>

                <h1>
                    Random Forest
                </h1>

                <p>
                    Klasifikasi Ojek
                </p>

            </div>

        </div>


        <!-- =================================================
             MENU
             ================================================= -->

        <nav class="menu">


            <!-- DASHBOARD -->

            <a
                href="index.php?page=dashboard"
                class="<?= $page == 'dashboard' ? 'active' : ''; ?>"
            >
                Dashboard
            </a>


            <!-- DATA KUESIONER -->

            <a
                href="index.php?page=kuesioner"
                class="<?= $page == 'kuesioner' ? 'active' : ''; ?>"
            >
                Data Responden
            </a>


            <!-- HASIL KLASIFIKASI -->

            <a
                href="index.php?page=hasil"
                class="<?= $page == 'hasil' ? 'active' : ''; ?>"
            >
                Hasil Klasifikasi
            </a>

            <a
                href="index.php?page=dataset_testing"
                class="<?= $page == 'dataset_testing' ? 'active' : ''; ?>"
            >
                Dataset
            </a>


            <!-- EVALUASI MODEL -->

            <a
                href="index.php?page=evaluasi"
                class="<?= $page == 'evaluasi' ? 'active' : ''; ?>"
            >
                Evaluasi Model
            </a>


            <!-- LAPORAN -->

            <a
                href="index.php?page=laporan"
                class="<?= $page == 'laporan' ? 'active' : ''; ?>"
            >
                Laporan
            </a>


        </nav>

    </aside>


    <!-- =====================================================
         MAIN CONTENT
         ===================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        


        <!-- =================================================
             CONTENT
             ================================================= -->

        <section class="content">

            <?php

            /*
             * Memuat halaman berdasarkan parameter ?page=
             *
             * Contoh:
             *
             * ?page=dataset
             *       ↓
             * pages/dataset.php
             *
             * ?page=dataset_testing
             *       ↓
             * pages/dataset_testing.php
             */

            include __DIR__ . '/pages/' . $page . '.php';

            ?>

        </section>


    </main>

</div>


<!-- =========================================================
     JAVASCRIPT
     ========================================================= -->

<script>

    const BASE_URL = "/admin/";

</script>


<script src="assets/js/app.js"></script>


</body>

</html>