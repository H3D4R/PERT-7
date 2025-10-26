<html>

<head>
    <title>Konversi Waktu Tempuh Ke Detik</title>
</head>

<body>
    <h1>Konversi Waktu Tempuh Ke Detik</h1>
    <?php
    /*
    Script ini akan mengkonversi waktu yang diwakilkan dalam 10:15:42 Yaitu
    10 jam, 15 menit dan 42 detik ke dalam satuan detik
    */
    $jam = 10;
    $menit = 15;
    $detik = 42;
    $jamkeDetik = $jam * 3600; // mengkonversi jam ke detik
    $menitkeDetik = $menit * 60; // konversi menit ke detik
    $detikkeDetik = $detik; // konversi detik
    $totalDetik = $jamkeDetik + $menitkeDetik + $detikkeDetik; // hitung total waktu dalam detik
    echo "<p>Ketika waktu " . $jam . ":" . $menit . ":" . $detik . " dinyatakan dalam
    satuan detik adalah " . $totalDetik . "</p>";
    ?>
</body>

</html>