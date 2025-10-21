<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 5 – Menghitung Gaji dan Lembur Karyawan</title>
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
            width: 70%;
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
        .normal {
            color: blue;
        }
        .lembur {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Tugas 5 – Menghitung Gaji dan Lembur Karyawan</h2>

    <!-- Form input jam kerja -->
    <form method="post">
        <label>Masukkan Jam Kerja 4 Karyawan:</label><br>
        <?php
        for ($i = 1; $i <= 4; $i++) {
            echo "Karyawan $i: <input type='number' name='jam[]' min='0' required> jam<br>";
        }
        ?>
        <button type="submit" name="hitung">Hitung Gaji</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $jam = $_POST['jam'];
        $gaji_per_jam = 20000;
        $gaji_lembur = 25000;

        echo "<table>";
        echo "<tr>
                <th>No</th>
                <th>Jam Kerja</th>
                <th>Jam Lembur</th>
                <th>Gaji Normal (Rp)</th>
                <th>Gaji Lembur (Rp)</th>
                <th>Total Gaji (Rp)</th>
              </tr>";

        for ($i = 0; $i < count($jam); $i++) {
            $jam_normal = $jam[$i];
            $lembur = 0;
            $total_gaji = 0;
            $gajiNormal = 0;
            $gajiLembur = 0;

            // Percabangan: jika lebih dari 40 jam → lembur
            if ($jam[$i] > 40) {
                $lembur = $jam[$i] - 40;
                $jam_normal = 40;
            }

            // Hitung gaji
            $gajiNormal = $jam_normal * $gaji_per_jam;
            $gajiLembur = $lembur * $gaji_lembur;
            $total_gaji = $gajiNormal + $gajiLembur;

            echo "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>{$jam[$i]}</td>
                    <td class='" . ($lembur > 0 ? "lembur" : "normal") . "'>$lembur</td>
                    <td>" . number_format($gajiNormal, 0, ',', '.') . "</td>
                    <td>" . number_format($gajiLembur, 0, ',', '.') . "</td>
                    <td><b>" . number_format($total_gaji, 0, ',', '.') . "</b></td>
                  </tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>
