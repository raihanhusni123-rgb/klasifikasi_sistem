<?php

require_once __DIR__ . '/../../config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID data tidak valid.");
}

$id = (int) $_GET['id'];


/* =====================================================
   HAPUS HASIL KLASIFIKASI TERKAIT
   ===================================================== */

$query_hasil = mysqli_query(
    $conn,
    "DELETE FROM tbl_hasil_kuisioner_baru
     WHERE kuesioner_baru_id = $id"
);

if (!$query_hasil) {
    die(
        "Gagal menghapus hasil klasifikasi: "
        . mysqli_error($conn)
    );
}


/* =====================================================
   HAPUS DATA KUESIONER
   ===================================================== */

$query_kuesioner = mysqli_query(
    $conn,
    "DELETE FROM tbl_kuesioner_baru
     WHERE id = $id"
);

if (!$query_kuesioner) {
    die(
        "Gagal menghapus data kuesioner: "
        . mysqli_error($conn)
    );
}


/* =====================================================
   KEMBALI KE HALAMAN KUESIONER
   ===================================================== */

header("Location: ../index.php?page=kuesioner");
exit;