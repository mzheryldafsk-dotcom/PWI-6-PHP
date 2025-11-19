<?php
echo "<h2>Latihan 2: Tabel Perkalian Matriks (10x10)</h2>";

// Memulai tag HTML untuk tabel dan menambahkan border/style
echo "<table border='1' cellpadding='5' cellspacing='0'>";

// --- Membuat Header Kolom (bilangan 1 sampai 10) ---
echo "<thead>";
echo "<tr>";
echo "<th style='background-color: lightgray;'>bilangan</th>"; // Sel kosong di pojok kiri atas
// Loop untuk membuat header kolom (1-10)
for ($col = 1; $col <= 10; $col++) {
    echo "<th style='background-color: #1edb1e; color: white;'>$col</th>"; // Header kolom
}
echo "</tr>";
echo "</thead>";

// --- Membuat Isi Tabel (Perkalian) ---
echo "<tbody>";
// Loop luar untuk Baris (i = 1 sampai 10)
for ($row = 1; $row <= 10; $row++) {
    echo "<tr>";
    
    // Header Baris (Bilangan di sisi kiri)
    echo "<th style='background-color: #1edb1e; color: white;'>$row</th>";
    
    // Loop dalam untuk Kolom (j = 1 sampai 10)
    for ($col = 1; $col <= 10; $col++) {
        
        // Hitung hasil perkalian
        $result = $row * $col;
        
        // Menentukan warna latar belakang (sesuai contoh gambar, saya gunakan biru)
        $style = "style='background-color: #1e87db; color: white;'";
        
        // Tampilkan hasil perkalian di dalam sel tabel
        echo "<td $style>$result</td>";
    }
    
    echo "</tr>";
}
echo "</tbody>";

// Menutup tag HTML tabel
echo "</table>";

?>