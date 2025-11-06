<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = $angka1 + $angka2;
    elseif ($op == "kurang") $hasil = $angka1 - $angka2;
    elseif ($op == "kali") $hasil = $angka1 * $angka2;
    elseif ($op == "bagi") {
        if ($angka2 != 0) $hasil = $angka1 / $angka2;
        else $hasil = "Error: Tidak bisa dibagi 0";
    } else {
        $hasil = "Operasi tidak valid";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 300px;
        }

        input[type="number"], select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            margin-top: 20px;
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Sederhana</h2>
        <form method="post">
            <input type="number" name="angka1" required placeholder="Angka pertama" value="<?= isset($angka1) ? $angka1 : '' ?>">
            <input type="number" name="angka2" required placeholder="Angka kedua" value="<?= isset($angka2) ? $angka2 : '' ?>">
            <select name="operasi">
                <option value="tambah" <?= (isset($op) && $op == "tambah") ? 'selected' : '' ?>>Tambah</option>
                <option value="kurang" <?= (isset($op) && $op == "kurang") ? 'selected' : '' ?>>Kurang</option>
                <option value="kali" <?= (isset($op) && $op == "kali") ? 'selected' : '' ?>>Kali</option>
                <option value="bagi" <?= (isset($op) && $op == "bagi") ? 'selected' : '' ?>>Bagi</option>
            </select>
            <button type="submit">Hitung</button>
        </form>

        <?php if(isset($hasil)): ?>
            <div class="hasil">Hasil: <?= $hasil ?></div>
        <?php endif; ?>
    </div>
</body>
</html>


