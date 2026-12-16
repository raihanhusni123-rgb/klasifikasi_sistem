
<?php

session_start();

// ==========================================
// 1. KONFIGURASI DATABASE
// ==========================================

$host = "localhost";
$user = "root";
$password = "";
$database = "db_ojek_random_forest";

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// ==========================================
// 2. MENGAMBIL DATA FORM
// ==========================================

$nama_driver = $_POST["nama_driver"] ?? "";

$features = [
    "kondisi_driver",
    "ketepatan_waktu",
    "sikap_driver",
    "kenyamanan_berkendara",
    "komunikasi",
    "harga",
    "keamanan_berkendara",
    "aturan_berkendara",
    "kondisi_kendaraan"
];

$data = [];

foreach ($features as $feature) {

    if (!isset($_POST[$feature]) || !is_numeric($_POST[$feature])) {
        die("Data tidak valid atau tidak ditemukan: " . htmlspecialchars($feature));
    }

    $data[$feature] = (int) $_POST[$feature];
}

if ($nama_driver === "") {
    die("Nama driver belum diisi.");
}

// ==========================================
// 3. MENYIMPAN DATA KUESIONER
// ==========================================

$sql = "
INSERT INTO tbl_kuesioner_baru
(
    nama_driver,
    kondisi_driver,
    ketepatan_waktu,
    sikap_driver,
    kenyamanan_berkendara,
    komunikasi,
    harga,
    keamanan_berkendara,
    aturan_berkendara,
    kondisi_kendaraan
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Gagal menyiapkan query: " . $conn->error);
}

$stmt->bind_param(
    "siiiiiiiii",
    $nama_driver,
    $data["kondisi_driver"],
    $data["ketepatan_waktu"],
    $data["sikap_driver"],
    $data["kenyamanan_berkendara"],
    $data["komunikasi"],
    $data["harga"],
    $data["keamanan_berkendara"],
    $data["aturan_berkendara"],
    $data["kondisi_kendaraan"]
);

if (!$stmt->execute()) {
    die("Gagal menyimpan kuesioner: " . $stmt->error);
}

$kuesioner_baru_id = $conn->insert_id;

$stmt->close();

// ==========================================
// 4. MENYIAPKAN DATA JSON
// ==========================================

$json_data = json_encode($data);

if ($json_data === false) {
    die("Gagal mengubah data menjadi JSON.");
}

// ==========================================
// 5. MENJALANKAN PYTHON
// ==========================================

$python = "C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python311\\python.exe";

$script = "C:\\xampp\\htdocs\\ojek_mahasiswa\\admin\\python\\predict_model.py";

if (!file_exists($python)) {
    die("Python tidak ditemukan: " . htmlspecialchars($python));
}

if (!file_exists($script)) {
    die("File predict_model.py tidak ditemukan.");
}

$command = escapeshellarg($python) . " " . escapeshellarg($script);

$process = proc_open(
    $command,
    [
        0 => ["pipe", "r"],
        1 => ["pipe", "w"],
        2 => ["pipe", "w"]
    ],
    $pipes
);

if (!is_resource($process)) {
    die("Gagal menjalankan proses Python.");
}

// ==========================================
// 6. MENGIRIM DATA KE PYTHON
// ==========================================

fwrite($pipes[0], $json_data);
fclose($pipes[0]);

// ==========================================
// 7. MEMBACA HASIL PYTHON
// ==========================================

$output = stream_get_contents($pipes[1]);
fclose($pipes[1]);

$error = stream_get_contents($pipes[2]);
fclose($pipes[2]);

$exit_code = proc_close($process);

// ==========================================
// 8. MEMERIKSA HASIL PYTHON
// ==========================================

if ($exit_code !== 0) {

    echo "<h3>Python mengalami kesalahan!</h3>";

    echo "<pre>";
    echo htmlspecialchars($error);
    echo "</pre>";

    exit;
}

$result = json_decode($output, true);

if (!is_array($result)) {

    echo "<h3>Output Python tidak valid!</h3>";

    echo "<pre>";
    echo htmlspecialchars($output);
    echo "</pre>";

    exit;
}

if (
    !isset($result["status"]) ||
    $result["status"] !== "success"
) {

    echo "<h3>Gagal melakukan klasifikasi!</h3>";

    echo "<pre>";
    echo htmlspecialchars(
        $result["message"] ?? "Penyebab tidak diketahui."
    );
    echo "</pre>";

    exit;
}

// ==========================================
// 9. MENGAMBIL HASIL KLASIFIKASI
// ==========================================

$hasil_klasifikasi = $result["hasil_klasifikasi"];
$confidence = $result["confidence"];

// ==========================================
// 10. MENYIMPAN HASIL KE DATABASE
// ==========================================

$sql_hasil = "
INSERT INTO tbl_hasil_kuisioner_baru
(
    kuesioner_baru_id,
    hasil_klasifikasi,
    confidence
)
VALUES (?, ?, ?)
";

$stmt_hasil = $conn->prepare($sql_hasil);

if (!$stmt_hasil) {
    die("Gagal menyiapkan hasil: " . $conn->error);
}

$stmt_hasil->bind_param(
    "isd",
    $kuesioner_baru_id,
    $hasil_klasifikasi,
    $confidence
);

if (!$stmt_hasil->execute()) {
    die("Gagal menyimpan hasil: " . $stmt_hasil->error);
}

$stmt_hasil->close();

// ==========================================
// 11. MENYIMPAN SESSION
// ==========================================

$_SESSION["nama_driver"] = $nama_driver;

$_SESSION["data_input"] = $data;

$_SESSION["kuesioner_baru_id"] = $kuesioner_baru_id;

$_SESSION["hasil_klasifikasi"] = $hasil_klasifikasi;

$_SESSION["confidence"] = $confidence;

// ==========================================
// 12. REDIRECT KE HALAMAN HASIL
// ==========================================

$conn->close();

header("Location: hasil.php");
exit;

?>
