<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 2 – Menghitung Total Harga Belanja dan Diskon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f7f9fc;
        }
        h2 { color: #333; }
        input[type=number] {
            width: 100px;
            padding: 5px;
            margin: 4px;
        }
        button {
            margin-top: 10px;
            padding: 6px 12px;
            cursor: pointer;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            width: 60%;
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

    <h2>Tugas 2 – Menghitung Total Harga Belanja dan Diskon</h2>

    <!-- Form input harga barang -->
    <form method="post">
        <label>Masukkan Harga 5 Barang:</label><br>
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "Barang $i: <input type='number' name='harga[]' min='0' required><br>";
        }
        ?>
        <button type="submit" name="hitung">Hitung Total</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $harga = $_POST['harga'];
        $total = 0;

        echo "<table>";
        echo "<tr><th>No</th><th>Harga Asli (Rp)</th><th>Diskon</th><th>Harga Setelah Diskon (Rp)</th></tr>";

        for ($i = 0; $i < count($harga); $i++) {
            $diskon = 0;
            $hargaDiskon = $harga[$i];

            // Percabangan untuk menentukan diskon 10% jika harga > 30000
            if ($harga[$i] > 30000) {
                $diskon = 0.1 * $harga[$i];
                $hargaDiskon = $harga[$i] - $diskon;
            }

            echo "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>" . number_format($harga[$i], 0, ',', '.') . "</td>
                    <td>" . ($diskon > 0 ? "10%" : "-") . "</td>
                    <td>" . number_format($hargaDiskon, 0, ',', '.') . "</td>
                  </tr>";

            $total += $hargaDiskon;
        }

        echo "<tr><th colspan='3'>Total Akhir</th><th>Rp " . number_format($total, 0, ',', '.') . "</th></tr>";
        echo "</table>";
    }
    ?>

</body>
</html>
