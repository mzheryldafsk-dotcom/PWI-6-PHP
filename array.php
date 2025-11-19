<?php
echo "<h2>Latihan 1: Menampilkan Bilangan Genap dari 1 sampai 10</h2>";

// Menggunakan loop for untuk iterasi dari 1 hingga 10
for ($i = 1; $i <= 10; $i++) {
    
    // Memeriksa apakah bilangan ($i) adalah genap
    // Bilangan genap memiliki sisa 0 saat dibagi 2.
    if ($i % 2 == 0) {
        // Jika genap, tampilkan bilangan tersebut
        echo "Bilangan Genap: " . $i . "<br>";
    }
}

// Alternatif: Hanya mengiterasi bilangan genap (mulai dari 2, dan increment 2)
/*
echo "<h2>Latihan 1 (Alternatif): Menampilkan Bilangan Genap dari 1 sampai 10</h2>";
for ($i = 2; $i <= 10; $i += 2) {
    echo "Bilangan Genap: " . $i . "<br>";
}
*/

?>