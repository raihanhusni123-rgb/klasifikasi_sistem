<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

function query($sql)
{
    global $conn;

    return mysqli_query($conn, $sql);
}

function fetch_assoc($query)
{
    return mysqli_fetch_assoc($query);
}

function num_rows($query)
{
    return mysqli_num_rows($query);
}

function insert_id()
{
    global $conn;

    return mysqli_insert_id($conn);
}

function affected_rows()
{
    global $conn;

    return mysqli_affected_rows($conn);
}

function escape($value)
{
    global $conn;

    return mysqli_real_escape_string($conn, trim($value));
}

function getDashboardStats()
{
    global $conn;

    $data = [
        'total_data'  => 0,
        'baik'        => 0,
        'cukup_baik'  => 0,
        'kurang_baik' => 0,
        'akurasi'     => 0
    ];

    $q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_kuesioner");
    if ($q1 && mysqli_num_rows($q1) > 0) {
        $row = mysqli_fetch_assoc($q1);
        $data['total_data'] = (int)$row['total'];
    }

    $q2 = mysqli_query($conn, "
        SELECT hasil_klasifikasi, COUNT(*) AS total 
        FROM tbl_hasil_klasifikasi 
        GROUP BY hasil_klasifikasi
    ");

    if ($q2) {
        while ($row = mysqli_fetch_assoc($q2)) {
            $hasil = strtolower(str_replace(' ', '_', $row['hasil_klasifikasi']));
            if (isset($data[$hasil])) {
                $data[$hasil] = (int)$row['total'];
            }
        }
    }

    $q3 = mysqli_query($conn, "
        SELECT accuracy 
        FROM tbl_evaluasi_model 
        ORDER BY id DESC 
        LIMIT 1
    ");

    if ($q3 && mysqli_num_rows($q3) > 0) {
        $row = mysqli_fetch_assoc($q3);
        $data['akurasi'] = (float)$row['accuracy'];
    }

    return $data;
}

function getAllKuesioner()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT * 
        FROM tbl_kuesioner 
        ORDER BY id DESC
    ");
}

function getLatestKuesioner($limit = 5)
{
    global $conn;

    $limit = (int)$limit;

    return mysqli_query($conn, "
        SELECT * 
        FROM tbl_kuesioner 
        ORDER BY id DESC 
        LIMIT $limit
    ");
}

function getAllHasilKlasifikasi()
{
    global $conn;

    return mysqli_query($conn, "
       SELECT hk.*, k.nama_driver
FROM tbl_hasil_klasifikasi hk
LEFT JOIN tbl_kuesioner k ON hk.kuesioner_id = k.id
ORDER BY k.nama_driver ASC
    ");
}

function getLatestEvaluasi()
{
    global $conn;

    $q = mysqli_query($conn, "
        SELECT * 
        FROM tbl_evaluasi_model 
        ORDER BY id DESC 
        LIMIT 1
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        return mysqli_fetch_assoc($q);
    }

    return null;
}

function countKlasifikasiByLabel($label)
{
    global $conn;

    $label = escape($label);

    $q = mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM tbl_hasil_klasifikasi 
        WHERE hasil_klasifikasi = '$label'
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        return (int)$row['total'];
    }

    return 0;
}
function getLatestHasilKuesionerBaru()
{
    global $conn;

    $q = mysqli_query($conn, "
        SELECT 
            h.*,
            k.nama_driver,
            k.kondisi_driver,
            k.ketepatan_waktu,
            k.sikap_driver,
            k.kenyamanan_berkendara,
            k.komunikasi,
            k.harga,
            k.keamanan_berkendara,
            k.aturan_berkendara,
            k.kondisi_kendaraan
        FROM tbl_hasil_kuisioner_baru h
        LEFT JOIN tbl_kuesioner_baru k 
            ON h.kuesioner_baru_id = k.id
        ORDER BY h.id DESC
        LIMIT 1
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        return mysqli_fetch_assoc($q);
    }

    return null;
}
