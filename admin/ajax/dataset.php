<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';


/*
|--------------------------------------------------------------------------
| FIELD DATASET
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| JSON RESPONSE
|--------------------------------------------------------------------------
*/

function jsonResponse($status, $message, $extra = [])
{
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        array_merge(
            [
                'status'  => $status,
                'message' => $message
            ],
            $extra
        )
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| PATH FILE
|--------------------------------------------------------------------------
*/

function getTestIdsFile()
{
    return __DIR__ . '/../python/test_ids.json';
}


function getModelFile()
{
    return __DIR__ . '/../python/random_forest_model.pkl';
}


function getTrainingLogFile()
{
    return __DIR__ . '/../training_log.txt';
}


function getEvaluationLogFile()
{
    return __DIR__ . '/../evaluation_log.txt';
}


/*
|--------------------------------------------------------------------------
| HAPUS SELURUH FILE HASIL PROSES MACHINE LEARNING
|--------------------------------------------------------------------------
|
| File yang akan dihapus:
|
| 1. test_ids.json
| 2. random_forest_model.pkl
| 3. training_log.txt
| 4. evaluation_log.txt
|
*/

function invalidateTrainingFiles()
{
    $files = [
        getTestIdsFile(),
        getModelFile(),
        getTrainingLogFile(),
        getEvaluationLogFile()
    ];

    foreach ($files as $file) {

        if (file_exists($file)) {

            @unlink($file);
        }
    }
}


/*
|--------------------------------------------------------------------------
| BUAT TEST IDS
|--------------------------------------------------------------------------
|
| Dataset:
| 500 data
|
| Training:
| 400 data
|
| Testing:
| 100 data
|
| Random State:
| 42
|
*/

function prepareTestIds($groups)
{
    /*
    ----------------------------------------------------------------------
    Pastikan total dataset tepat 500
    ----------------------------------------------------------------------
    */

    $totalData = 0;

    foreach ($groups as $ids) {

        $totalData += count($ids);
    }


    if ($totalData !== 500) {

        throw new Exception(
            'Dataset harus berjumlah tepat 500 data. Saat ini: ' .
            $totalData
        );
    }


    /*
    ----------------------------------------------------------------------
    Seed random = 42
    ----------------------------------------------------------------------
    */

    mt_srand(42);


    /*
    ----------------------------------------------------------------------
    Ambil 20% dari setiap kelas
    ----------------------------------------------------------------------
    */

    $testIds = [];

    $fractions = [];

    $selectedPerClass = [];


    foreach ($groups as $label => $ids) {

        if (empty($ids)) {

            $selectedPerClass[$label] = [];

            $fractions[$label] = 0;

            continue;
        }


        shuffle($ids);


        $exact = count($ids) * 0.20;


        $take = (int) floor($exact);


        $fractions[$label] =
            $exact - $take;


        $selected =
            array_slice(
                $ids,
                0,
                $take
            );


        $selectedPerClass[$label] =
            $selected;


        foreach ($selected as $id) {

            $testIds[] =
                (int) $id;
        }
    }


    /*
    ----------------------------------------------------------------------
    Jika belum tepat 100,
    ambil tambahan berdasarkan pecahan terbesar
    ----------------------------------------------------------------------
    */

    $remaining =
        100 - count($testIds);


    arsort($fractions);


    foreach ($fractions as $label => $fraction) {

        if ($remaining <= 0) {

            break;
        }


        $ids =
            $groups[$label];


        $selected =
            $selectedPerClass[$label];


        foreach ($ids as $id) {

            if (
                !in_array(
                    $id,
                    $selected,
                    true
                )
            ) {

                $testIds[] =
                    (int) $id;


                $selectedPerClass[$label][] =
                    (int) $id;


                $remaining--;


                break;
            }
        }
    }


    /*
    ----------------------------------------------------------------------
    Pengaman tambahan
    ----------------------------------------------------------------------
    */

    if ($remaining > 0) {

        foreach ($groups as $label => $ids) {

            if ($remaining <= 0) {

                break;
            }


            foreach ($ids as $id) {

                if (
                    !in_array(
                        $id,
                        $testIds,
                        true
                    )
                ) {

                    $testIds[] =
                        (int) $id;


                    $remaining--;


                    if ($remaining <= 0) {

                        break;
                    }
                }
            }
        }
    }


    /*
    ----------------------------------------------------------------------
    Pastikan tepat 100 ID
    ----------------------------------------------------------------------
    */

    if (count($testIds) !== 100) {

        throw new Exception(
            'Gagal membuat tepat 100 data uji. Jumlah yang terbentuk: ' .
            count($testIds)
        );
    }


    /*
    ----------------------------------------------------------------------
    Hilangkan kemungkinan duplikat
    ----------------------------------------------------------------------
    */

    $testIds =
        array_values(
            array_unique(
                array_map(
                    'intval',
                    $testIds
                )
            )
        );


    if (count($testIds) !== 100) {

        throw new Exception(
            'Terdapat ID duplikat pada pembagian data uji.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Urutkan ID
    ----------------------------------------------------------------------
    */

    sort($testIds);


    /*
    ----------------------------------------------------------------------
    Data JSON
    ----------------------------------------------------------------------
    */

    $data = [

        'total_dataset' => 500,

        'training_data' => 400,

        'testing_data' => 100,

        'random_state' => 42,

        'test_ids' => $testIds

    ];


    /*
    ----------------------------------------------------------------------
    Encode JSON
    ----------------------------------------------------------------------
    */

    $json =
        json_encode(
            $data,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE
        );


    if ($json === false) {

        throw new Exception(
            'Gagal membuat JSON pembagian dataset.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Simpan test_ids.json
    ----------------------------------------------------------------------
    */

    $testIdsFile =
        getTestIdsFile();


    if (
        file_put_contents(
            $testIdsFile,
            $json,
            LOCK_EX
        ) === false
    ) {

        throw new Exception(
            'Gagal menyimpan test_ids.json.'
        );
    }


    return $testIds;
}


/*
|--------------------------------------------------------------------------
| ACTION
|--------------------------------------------------------------------------
*/

$action =
    $_GET['action']
    ??
    $_POST['action']
    ??
    '';


/*
|--------------------------------------------------------------------------
| EXPORT DATASET
|--------------------------------------------------------------------------
*/

if ($action === 'export') {

    $result =
        getAllKuesioner();


    $filename =
        'dataset-kuesioner-' .
        date('Y-m-d-His') .
        '.csv';


    header(
        'Content-Type: text/csv; charset=utf-8'
    );


    header(
        'Content-Disposition: attachment; filename="' .
        $filename .
        '"'
    );


    header(
        'Pragma: no-cache'
    );


    header(
        'Expires: 0'
    );


    $output =
        fopen(
            'php://output',
            'w'
        );


    /*
    BOM UTF-8
    */

    fwrite(
        $output,
        "\xEF\xBB\xBF"
    );


    /*
    Header CSV
    */

    fputcsv(
        $output,
        array_merge(
            ['nama_driver'],
            $fields,
            ['label', 'created_at']
        )
    );


    /*
    Data
    */

    if ($result) {

        while (
            $row =
            mysqli_fetch_assoc($result)
        ) {

            $name =
                (string)
                $row['nama_driver'];


            /*
            Cegah CSV Injection
            */

            if (
                preg_match(
                    '/^[=+\-@]/',
                    $name
                )
            ) {

                $name =
                    "'" .
                    $name;
            }


            $data =
                [$name];


            foreach ($fields as $field) {

                $data[] =
                    $row[$field];
            }


            $data[] =
                $row['label'];


            $data[] =
                $row['created_at'];


            fputcsv(
                $output,
                $data
            );
        }
    }


    fclose($output);

    exit;
}


/*
|--------------------------------------------------------------------------
| SEMUA ACTION SELAIN EXPORT HARUS POST
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
) {

    jsonResponse(
        false,
        'Method tidak valid.'
    );
}


/*
|--------------------------------------------------------------------------
| DELETE SATU DATA
|--------------------------------------------------------------------------
|
| Jika satu data dihapus:
|
| - Hasil klasifikasi data tersebut dihapus
| - Data kuesioner dihapus
| - Seluruh evaluasi model dihapus
| - Model lama dihapus
| - Test ID lama dihapus
| - Log training dihapus
| - Log evaluasi dihapus
|
| Evaluasi model harus dihapus karena dataset
| sudah berubah sehingga accuracy, precision,
| recall dan F1-Score lama tidak lagi valid.
|
*/

if ($action === 'delete') {

    $id =
        (int)
        ($_POST['id'] ?? 0);


    if ($id <= 0) {

        jsonResponse(
            false,
            'ID tidak valid.'
        );
    }


    mysqli_begin_transaction($conn);


    try {

        /*
        ------------------------------------------------------------------
        1. Hapus hasil klasifikasi
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_hasil_klasifikasi
                 WHERE kuesioner_id = $id"
            )
        ) {

            throw new Exception(
                'Gagal menghapus hasil klasifikasi: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        2. Hapus data kuesioner
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_kuesioner
                 WHERE id = $id"
            )
        ) {

            throw new Exception(
                'Gagal menghapus data kuesioner: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        3. Hapus seluruh evaluasi model
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_evaluasi_model"
            )
        ) {

            throw new Exception(
                'Gagal menghapus evaluasi model: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        Commit
        ------------------------------------------------------------------
        */

        mysqli_commit($conn);


        /*
        ------------------------------------------------------------------
        Dataset berubah.
        Semua file hasil proses lama harus dihapus.
        ------------------------------------------------------------------
        */

        invalidateTrainingFiles();


        /*
        ------------------------------------------------------------------
        Response
        ------------------------------------------------------------------
        */

        jsonResponse(
            true,
            'Data berhasil dihapus. Hasil klasifikasi, evaluasi model, pembagian dataset, model Random Forest, dan seluruh log lama telah dihapus.'
        );


    } catch (Throwable $error) {

        mysqli_rollback($conn);


        jsonResponse(
            false,
            'Gagal menghapus dataset: ' .
            $error->getMessage()
        );
    }
}


/*
|--------------------------------------------------------------------------
| DELETE ALL DATASET
|--------------------------------------------------------------------------
|
| Yang dihapus:
|
| DATABASE:
| - tbl_hasil_klasifikasi
| - tbl_evaluasi_model
| - tbl_kuesioner
|
| FILE:
| - test_ids.json
| - random_forest_model.pkl
| - training_log.txt
| - evaluation_log.txt
|
*/

if ($action === 'delete_all') {

    mysqli_begin_transaction($conn);


    try {

        /*
        ------------------------------------------------------------------
        1. Hapus seluruh hasil klasifikasi
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_hasil_klasifikasi"
            )
        ) {

            throw new Exception(
                'Gagal menghapus seluruh hasil klasifikasi: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        2. Hapus seluruh hasil evaluasi model
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_evaluasi_model"
            )
        ) {

            throw new Exception(
                'Gagal menghapus seluruh hasil evaluasi model: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        3. Hapus seluruh dataset
        ------------------------------------------------------------------
        */

        if (
            !query(
                "DELETE FROM tbl_kuesioner"
            )
        ) {

            throw new Exception(
                'Gagal menghapus seluruh dataset: ' .
                mysqli_error($conn)
            );
        }


        /*
        ------------------------------------------------------------------
        Commit transaksi database
        ------------------------------------------------------------------
        */

        mysqli_commit($conn);


        /*
        ------------------------------------------------------------------
        Hapus seluruh file hasil proses Machine Learning
        ------------------------------------------------------------------
        */

        invalidateTrainingFiles();


        /*
        ------------------------------------------------------------------
        Response
        ------------------------------------------------------------------
        */

        jsonResponse(
            true,
            'Semua dataset, hasil klasifikasi, hasil evaluasi model, model Random Forest, pembagian data testing, serta seluruh log berhasil dihapus.'
        );


    } catch (Throwable $error) {

        mysqli_rollback($conn);


        jsonResponse(
            false,
            'Gagal menghapus semua dataset: ' .
            $error->getMessage()
        );
    }
}


/*
|--------------------------------------------------------------------------
| IMPORT CSV
|--------------------------------------------------------------------------
*/

if ($action === 'import') {

    /*
    ----------------------------------------------------------------------
    Validasi file
    ----------------------------------------------------------------------
    */

    if (
        !isset(
            $_FILES['file_dataset']
        )
        ||
        $_FILES['file_dataset']['error']
        !== UPLOAD_ERR_OK
    ) {

        jsonResponse(
            false,
            'File CSV gagal diunggah.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Maksimal 5 MB
    ----------------------------------------------------------------------
    */

    if (
        $_FILES['file_dataset']['size']
        >
        5 * 1024 * 1024
    ) {

        jsonResponse(
            false,
            'Ukuran file CSV maksimal 5 MB.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Validasi extension
    ----------------------------------------------------------------------
    */

    $extension =
        strtolower(
            pathinfo(
                $_FILES['file_dataset']['name'],
                PATHINFO_EXTENSION
            )
        );


    if (
        $extension !== 'csv'
    ) {

        jsonResponse(
            false,
            'File harus menggunakan format CSV.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Pastikan database kosong
    ----------------------------------------------------------------------
    */

    $countResult =
        query(
            "SELECT COUNT(*) AS total
             FROM tbl_kuesioner"
        );


    if (!$countResult) {

        jsonResponse(
            false,
            'Gagal memeriksa jumlah dataset.'
        );
    }


    $countRow =
        mysqli_fetch_assoc(
            $countResult
        );


    $existingData =
        (int)
        $countRow['total'];


    /*
    ----------------------------------------------------------------------
    Dataset lama harus dihapus terlebih dahulu
    ----------------------------------------------------------------------
    */

    if ($existingData > 0) {

        jsonResponse(
            false,
            'Database masih memiliki ' .
            $existingData .
            ' data. Hapus seluruh dataset lama terlebih dahulu sebelum mengimport 500 data baru.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Buka CSV
    ----------------------------------------------------------------------
    */

    $handle =
        fopen(
            $_FILES['file_dataset']['tmp_name'],
            'r'
        );


    if (!$handle) {

        jsonResponse(
            false,
            'File CSV tidak dapat dibaca.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Baca header
    ----------------------------------------------------------------------
    */

    $header =
        fgetcsv($handle);


    if (!$header) {

        fclose($handle);


        jsonResponse(
            false,
            'File CSV kosong.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Normalisasi header
    ----------------------------------------------------------------------
    */

    $header =
        array_map(
            function ($column) {

                return strtolower(
                    trim(
                        (string) $column,
                        " \t\n\r\0\x0B\xEF\xBB\xBF"
                    )
                );
            },
            $header
        );


    /*
    ----------------------------------------------------------------------
    Kolom wajib
    ----------------------------------------------------------------------
    */

    $requiredColumns =
        array_merge(
            ['nama_driver'],
            $fields
        );


    $columnIndexes = [];


    foreach (
        $requiredColumns as $column
    ) {

        $index =
            array_search(
                $column,
                $header,
                true
            );


        if (
            $index === false
        ) {

            fclose($handle);


            jsonResponse(
                false,
                'Kolom wajib tidak ditemukan: ' .
                $column
            );
        }


        $columnIndexes[$column] =
            $index;
    }


    /*
    ----------------------------------------------------------------------
    SQL INSERT
    ----------------------------------------------------------------------
    */

    $sql = '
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
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ';


    $statement =
        mysqli_prepare(
            $conn,
            $sql
        );


    if (!$statement) {

        fclose($handle);


        jsonResponse(
            false,
            'Gagal menyiapkan proses import.'
        );
    }


    /*
    ----------------------------------------------------------------------
    Variabel import
    ----------------------------------------------------------------------
    */

    mysqli_begin_transaction($conn);


    $imported = 0;

    $lineNumber = 1;


    /*
    ----------------------------------------------------------------------
    Simpan ID berdasarkan kelas
    ----------------------------------------------------------------------
    */

    $importedGroups = [

        'Baik' => [],

        'Cukup Baik' => [],

        'Kurang Baik' => []

    ];


    try {

        /*
        ------------------------------------------------------------------
        Baca seluruh baris CSV
        ------------------------------------------------------------------
        */

        while (
            ($row = fgetcsv($handle))
            !== false
        ) {

            $lineNumber++;


            /*
            --------------------------------------------------------------
            Lewati baris kosong
            --------------------------------------------------------------
            */

            if (
                count($row) === 1
                &&
                trim(
                    (string)
                    $row[0]
                ) === ''
            ) {

                continue;
            }


            /*
            --------------------------------------------------------------
            Nama driver
            --------------------------------------------------------------
            */

            $name =
                trim(
                    (string)
                    (
                        $row[
                            $columnIndexes[
                                'nama_driver'
                            ]
                        ]
                        ??
                        ''
                    )
                );


            if ($name === '') {

                throw new Exception(
                    'Nama driver kosong pada baris ' .
                    $lineNumber
                );
            }


            /*
            --------------------------------------------------------------
            Validasi 9 variabel
            --------------------------------------------------------------
            */

            $values = [];


            foreach (
                $fields as $field
            ) {

                $rawValue =
                    trim(
                        (string)
                        (
                            $row[
                                $columnIndexes[
                                    $field
                                ]
                            ]
                            ??
                            ''
                        )
                    );


                /*
                ----------------------------------------------------------
                Nilai harus 1 sampai 5
                ----------------------------------------------------------
                */

                if (
                    !ctype_digit(
                        $rawValue
                    )
                    ||
                    (int) $rawValue < 1
                    ||
                    (int) $rawValue > 5
                ) {

                    throw new Exception(
                        'Nilai ' .
                        $field .
                        ' pada baris ' .
                        $lineNumber .
                        ' harus berupa angka 1-5.'
                    );
                }


                $values[] =
                    (int)
                    $rawValue;
            }


            /*
            --------------------------------------------------------------
            Tentukan label
            --------------------------------------------------------------
            */

            $average =
                array_sum(
                    $values
                )
                /
                count(
                    $values
                );


            $label =
                $average >= 4
                ?
                'Baik'
                :
                (
                    $average >= 3
                    ?
                    'Cukup Baik'
                    :
                    'Kurang Baik'
                );


            /*
            --------------------------------------------------------------
            INSERT DATABASE
            --------------------------------------------------------------
            */

            mysqli_stmt_bind_param(
                $statement,
                'siiiiiiiiis',
                $name,
                $values[0],
                $values[1],
                $values[2],
                $values[3],
                $values[4],
                $values[5],
                $values[6],
                $values[7],
                $values[8],
                $label
            );


            if (
                !mysqli_stmt_execute(
                    $statement
                )
            ) {

                throw new Exception(
                    'Gagal menyimpan data pada baris ' .
                    $lineNumber .
                    ': ' .
                    mysqli_stmt_error(
                        $statement
                    )
                );
            }


            /*
            --------------------------------------------------------------
            Ambil ID database yang baru dibuat
            --------------------------------------------------------------
            */

            $newId =
                mysqli_insert_id(
                    $conn
                );


            if ($newId <= 0) {

                throw new Exception(
                    'Gagal mendapatkan ID data pada baris ' .
                    $lineNumber
                );
            }


            /*
            --------------------------------------------------------------
            Simpan ID berdasarkan kelas
            --------------------------------------------------------------
            */

            $importedGroups[
                $label
            ][] =
                (int)
                $newId;


            $imported++;
        }


        /*
        ------------------------------------------------------------------
        Validasi jumlah data
        ------------------------------------------------------------------
        */

        if ($imported !== 500) {

            throw new Exception(
                'File CSV harus berisi tepat 500 data. ' .
                'Data yang berhasil dibaca: ' .
                $imported
            );
        }


        /*
        ------------------------------------------------------------------
        Commit dataset
        ------------------------------------------------------------------
        */

        mysqli_commit($conn);


        fclose($handle);


        mysqli_stmt_close(
            $statement
        );


        /*
        ------------------------------------------------------------------
        Buat pembagian 400 / 100
        ------------------------------------------------------------------
        */

        $testIds =
            prepareTestIds(
                $importedGroups
            );


        /*
        ------------------------------------------------------------------
        Pastikan tepat 100 data uji
        ------------------------------------------------------------------
        */

        if (
            count($testIds) !== 100
        ) {

            throw new Exception(
                'Jumlah ID data uji bukan 100.'
            );
        }


        /*
        ------------------------------------------------------------------
        Hitung data latih
        ------------------------------------------------------------------
        */

        $trainingCount =
            500 -
            count($testIds);


        /*
        ------------------------------------------------------------------
        Response berhasil
        ------------------------------------------------------------------
        */

        jsonResponse(
            true,
            '500 data berhasil diimport. Dataset berhasil dibagi menjadi 400 data latih dan 100 data uji.',
            [
                'imported' =>
                    500,

                'training_data' =>
                    $trainingCount,

                'testing_data' =>
                    count($testIds),

                'test_ids' =>
                    $testIds
            ]
        );


    } catch (Throwable $error) {

        /*
        ------------------------------------------------------------------
        Rollback jika terjadi kesalahan
        ------------------------------------------------------------------
        */

        mysqli_rollback($conn);


        fclose($handle);


        mysqli_stmt_close(
            $statement
        );


        /*
        ------------------------------------------------------------------
        Hapus file hasil proses lama
        ------------------------------------------------------------------
        */

        invalidateTrainingFiles();


        /*
        ------------------------------------------------------------------
        Response error
        ------------------------------------------------------------------
        */

        jsonResponse(
            false,
            $error->getMessage()
        );
    }
}


/*
|--------------------------------------------------------------------------
| ACTION TIDAK DIKENAL
|--------------------------------------------------------------------------
*/

jsonResponse(
    false,
    'Action tidak valid.'
);