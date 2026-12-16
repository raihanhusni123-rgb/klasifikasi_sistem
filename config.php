<?php
date_default_timezone_set('Asia/Jakarta');
define('BASEPATH', true);

$config = [
    'web' => [
        'title'       => 'Klasifikasi Perilaku Driver Ojek Mahasiswa',
        'description' => 'Sistem klasifikasi perilaku driver ojek mahasiswa Universitas Malikussaleh menggunakan metode Random Forest.',
        'url'         => 'http://localhost/ojek-random-forest/',
        'author'      => 'Raihan Ichwanul Husni Harahap',
        'year'        => '2026'
    ],

    'db' => [
        'host'     => 'localhost',  
        'username' => 'root',
        'password' => '',
        'database' => 'db_ojek_random_forest'
    ]
];

$conn = mysqli_connect(
    $config['db']['host'],
    $config['db']['username'],
    $config['db']['password'],
    $config['db']['database']
);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

function base_url($path = '')
{
    global $config;

    return rtrim($config['web']['url'], '/') . '/' . ltrim($path, '/');
}

function clean($data)
{
    global $conn;

    return mysqli_real_escape_string($conn, trim($data));
}