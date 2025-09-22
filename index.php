<?php
// Data array siswa
$siswa = [
    "Ridea" => 85,
    "Sindi" => 70,
    "Alfin" => 90,
    "tio"   => 75,
    "Mira"  => 80
];

// Foreach untuk menampilkan data
foreach ($siswa as $nama => $nilai) {
    // Tentukan keterangan lulus atau tidak
    if ($nilai > 75) {
        $keterangan = "Lulus";
    } else {
        $keterangan = "Tidak Lulus";
    }

    // Cetak hasil
    echo "Nama: $nama, Nilai: $nilai, Keterangan: $keterangan <br>";
}
?>
