<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "koneksi.php";

$sql = "SELECT nama, jurusan, kelas, rombel, rayon FROM murid";
$query = mysqli_query($conn, $sql);

if (mysqli_num_rows($query) > 0) {
    $data_siswa = array();
    while ($hasilData = mysqli_fetch_assoc($query)) {
        $data_siswa[] = $hasilData;
    }

    echo json_encode([
        "data" => $data_siswa
    ]); 
} else {
    echo json_encode([
        "data" => []
    ]);
}

mysqli_close($conn);