<html>

<head>
    <title>Konversi jumlah detik ke satuan jam-menit-detik</title>
</head>

<body>
    <h1>Konversi jumlah detik ke satuan jam-menit-detik</h1>
    <?php
    /*
    Script ini merupakan kebalikan dari proses di atas.
    Script ini akan mengkonversi waktu yang diketahui dalam satuan detik
    ke dalam satuan jam-menit-detik.
    Diketahui waktu dalam detik adalah 15789 detik akan dikonversi ke
    satuan X jam, Y menit dan Z detik.
    */

    $totalDetik = 15789; // total detik awal

    // proses konversi waktu dalam jam
    $sisa = $totalDetik % 3600;
    $dalamJam = ($totalDetik - $sisa) / 3600;
    // $sisa dari perhitungan jam digunakan untuk menghitung menitnya
    $totalDetik = $sisa;

    // proses konversi waktu dalam menit
    $sisa = $totalDetik % 60;
    $dalamMenit = ($totalDetik - $sisa) / 60;
    // $sisa yang terbaru masih digunakan untuk menghitung detiknya
    $totalDetik = $sisa;

    // proses konversi waktu dalam detik
    $sisa = $totalDetik % 1;
    $dalamDetik = ($totalDetik - $sisa) / 1;

    echo "<p>Hasil konversinya adalah " . $dalamJam . " jam - " . $dalamMenit . " menit - " . $dalamDetik . " detik</p>";
    ?>
</body>

</html>