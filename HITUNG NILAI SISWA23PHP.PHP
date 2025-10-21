<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 1 – Menghitung Rata-Rata Nilai Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
        }
        h2 { color: #333; }
        input[type=number] {
            width: 60px;
            padding: 5px;
            margin: 3px;
        }
        button {
            margin-top: 10px;
            padding: 6px 12px;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            width: 50%;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th { background: #e0e0e0; }
    </style>
</head>
<body>

    <h2>Tugas 1 – Menghitung Rata-Rata Nilai Siswa</h2>

    <!-- Form input nilai -->
    <form method="post">
        <label>Masukkan Nilai 5 Siswa:</label><br>
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "Nilai $i: <input type='number' name='nilai[]' min='0' max='100' required><br>";
        }
        ?>
        <button type="submit" name="hitung">Hitung Rata-rata</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $nilai = $_POST['nilai'];
        $jumlah = 0;

        // Menjumlahkan semua nilai dengan perulangan
        for ($i = 0; $i < count($nilai); $i++) {
            $jumlah += $nilai[$i];
        }

        // Menghitung rata-rata
        $rata = $jumlah / count($nilai);

        // Menentukan kelulusan
        if ($rata >= 75) {
            $keterangan = "Lulus";
        } else {
            $keterangan = "Tidak Lulus";
        }

        // Menampilkan hasil dalam tabel
        echo "<table>";
        echo "<tr><th>No</th><th>Nilai</th></tr>";

        for ($i = 0; $i < count($nilai); $i++) {
            echo "<tr><td>" . ($i + 1) . "</td><td>" . $nilai[$i] . "</td></tr>";
        }

        echo "<tr><th>Rata-rata</th><td>$rata</td></tr>";
        echo "<tr><th>Keterangan</th><td><strong>$keterangan</strong></td></tr>";
        echo "</table>";
    }
    ?>

</body>
</html>
