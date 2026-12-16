<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => false,
        'message' => 'Method tidak valid'
    ]);
    exit;
}

$nama_driver = escape($_POST['nama_driver'] ?? '');

$fields = [
    'kondisi_driver',
    'ketepatan_waktu',
    'sikap_driver',
    'kenyamanan_berkendara',
    'komunikasi',
    'harga',
    'keamanan_berkendara',
    'aturan_berkendara',
    'kondisi_kendaraan'
];

if ($nama_driver === '') {
    echo json_encode([
        'status' => false,
        'message' => 'Nama driver wajib diisi'
    ]);
    exit;
}

$values = [];

foreach ($fields as $field) {
    $value = (int)($_POST[$field] ?? 0);

    if ($value < 1 || $value > 5) {
        echo json_encode([
            'status' => false,
            'message' => 'Semua nilai kuesioner wajib dipilih'
        ]);
        exit;
    }

    $values[$field] = $value;
}

// Label selalu dihitung di server agar konsisten dan tidak dapat dimanipulasi.
$average = array_sum($values) / count($values);
$label = $average >= 4 ? 'Baik' : ($average >= 3 ? 'Cukup Baik' : 'Kurang Baik');

$query = "
    INSERT INTO tbl_kuesioner (
        nama_driver,
        kondisi_driver,
        ketepatan_waktu,
        sikap_driver,
        kenyamanan_berkendara,
        komunikasi,
        harga,
        keamanan_berkendara,
        aturan_berkendara,
        kondisi_kendaraan,
        label
    ) VALUES (
        '$nama_driver',
        '{$values['kondisi_driver']}',
        '{$values['ketepatan_waktu']}',
        '{$values['sikap_driver']}',
        '{$values['kenyamanan_berkendara']}',
        '{$values['komunikasi']}',
        '{$values['harga']}',
        '{$values['keamanan_berkendara']}',
        '{$values['aturan_berkendara']}',
        '{$values['kondisi_kendaraan']}',
        '$label'
    )
";

if (query($query)) {
    echo json_encode([
        'status' => true,
        'message' => 'Data kuesioner berhasil disimpan dengan label ' . $label,
        'label' => $label,
        'average' => round($average, 2)
    ]);
} else {
    echo json_encode([
        'status' => false,
        'message' => 'Gagal menyimpan data'
    ]);
}
