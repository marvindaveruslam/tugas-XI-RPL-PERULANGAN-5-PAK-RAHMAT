<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 3 – Menentukan Status Kehadiran Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9fafc;
        }
        h2 {
            color: #333;
        }
        input[type=text] {
            padding: 6px;
            margin: 5px;
            width: 200px;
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
        .izin {
            color: red;
        }
        .hadir {
            color: green;
        }
    </style>
</head>
<body>

    <h2>Tugas 3 – Menentukan Status Kehadiran Karyawan</h2>

    <!-- Form untuk input nama karyawan -->
    <form method="post">
        <label>Masukkan Nama 5 Karyawan:</label><br>
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "Karyawan $i: <input type='text' name='nama[]' placeholder='Nama...' required><br>";
        }
        ?>
        <button type="submit" name="tampilkan">Tampilkan Kehadiran</button>
    </form>

    <?php
    if (isset($_POST['tampilkan'])) {
        $nama = $_POST['nama'];

        echo "<table>";
        echo "<tr><th>No</th><th>Nama Karyawan</th><th>Status Kehadiran</th></tr>";

        for ($i = 0; $i < count($nama); $i++) {
            // Nomor urut
            $nomor = $i + 1;

            // Percabangan: genap = hadir, ganjil = izin
            if ($nomor % 2 == 0) {
                $status = "<span class='hadir'>Hadir</span>";
            } else {
                $status = "<span class='izin'>Izin</span>";
            }

            echo "<tr>
                    <td>$nomor</td>
                    <td>{$nama[$i]}</td>
                    <td>$status</td>
                  </tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>
