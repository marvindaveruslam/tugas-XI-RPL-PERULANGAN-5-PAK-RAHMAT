<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 4 – Memberi Nilai Huruf pada Daftar Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9fafc;
        }
        h2 {
            color: #333;
        }
        input[type=number] {
            padding: 6px;
            margin: 5px;
            width: 100px;
        }
        button {
            padding: 6px 12px;
            cursor: pointer;
            margin-top: 10px;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
            width: 60%;
            background: white;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #e0e0e0;
        }
        .a { color: green; font-weight: bold; }
        .b { color: blue; }
        .c { color: orange; }
        .d { color: red; }
    </style>
</head>
<body>

    <h2>Tugas 4 – Memberi Nilai Huruf pada Daftar Nilai</h2>

    <!-- Form untuk input nilai -->
    <form method="post">
        <label>Masukkan Nilai 5 Karyawan:</label><br>
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "Nilai Karyawan $i: <input type='number' name='nilai[]' min='0' max='100' required><br>";
        }
        ?>
        <button type="submit" name="tampilkan">Tampilkan Nilai Huruf</button>
    </form>

    <?php
    if (isset($_POST['tampilkan'])) {
        $nilai = $_POST['nilai'];

        echo "<table>";
        echo "<tr><th>No</th><th>Nilai Angka</th><th>Nilai Huruf</th></tr>";

        for ($i = 0; $i < count($nilai); $i++) {
            $huruf = "";
            $kelas = "";

            // Percabangan if-else bersarang
            if ($nilai[$i] >= 85) {
                $huruf = "A (Sangat Baik)";
                $kelas = "a";
            } elseif ($nilai[$i] >= 70) {
                $huruf = "B (Baik)";
                $kelas = "b";
            } elseif ($nilai[$i] >= 60) {
                $huruf = "C (Cukup)";
                $kelas = "c";
            } else {
                $huruf = "D (Kurang)";
                $kelas = "d";
            }

            echo "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>{$nilai[$i]}</td>
                    <td class='$kelas'>$huruf</td>
                  </tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>
