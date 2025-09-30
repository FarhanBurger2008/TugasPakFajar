<?php
// Tahap 1: Input jumlah siswa (otomatis 21 siswa)
$jumlah_siswa = 21;

// Jika data sudah diisi
if (isset($_POST['simpan'])) {
    $siswa = $_POST['siswa'];

    echo "<h2>Daftar Data Siswa</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>No</th>
            <th>Nama Panggilan</th>
            <th>Nama Lengkap</th>
            <th>Umur</th>
          </tr>";

    foreach ($siswa as $index => $data) {
        echo "<tr>";
        echo "<td>" . ($index+1) . "</td>";
        echo "<td>" . htmlspecialchars($data['panggilan']) . "</td>";
        echo "<td>" . htmlspecialchars($data['lengkap']) . "</td>";
        echo "<td>" . htmlspecialchars($data['umur']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    // Form input 21 siswa
    echo "<h2>Input Data 21 Siswa</h2>";
    echo "<form method='post'>";
    for ($i = 1; $i <= $jumlah_siswa; $i++) {
        echo "<fieldset style='margin-bottom:10px;'>";
        echo "<legend>Siswa ke-$i</legend>";
        echo "Nama Panggilan: <input type='text' name='siswa[$i][panggilan]' required><br><br>";
        echo "Nama Lengkap: <input type='text' name='siswa[$i][lengkap]' required><br><br>";
        echo "Umur: <input type='number' name='siswa[$i][umur]' required><br>";
        echo "</fieldset>";
    }
    echo "<input type='submit' name='simpan' value='Simpan Data'>";
    echo "</form>";
}
?>
