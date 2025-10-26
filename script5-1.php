<html>

<head>
    <title>Menghitung Komisi Salesman</title>
</head>

<body>
    <h1>Menghitung Komisi Salesman</h1>
    <?php
    /*
    Script ini akan menghitung komisi salesman berdasarkan nilai penjualan
    yang dicapai. Nilai penjualan yang dicapai: Rp. 1.500.000,-
    Ketentuan komisinya adalah 5% dari nilai penjualan yang dicapai
    */
    $nilaiJual = 1500000; // nilai penjualan yang dicapai salesman
    $komisi = 0.05 * $nilaiJual; // menghitung komisi yaitu 5% dari nilai penjualan
    echo "<p>Nilai penjualan salesman: Rp. " . $nilaiJual . ",-</p>"; // menampilkan nilai penjualan salesman
    echo "<p>Komisi yang didapat salesman adalah Rp. " . $komisi . ",-</p>";
    // menampilkan hasil perhitungan komisi
    ?>
</body>

</html>