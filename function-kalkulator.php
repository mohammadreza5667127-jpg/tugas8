<?php
function tambah($a, $b) { return $a + $b; }
function kurang($a, $b) { return $a - $b; }
function kali($a, $b)   { return $a * $b; }
function bagi($a, $b)   { return $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0"; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = tambah($angka1, $angka2);
    elseif ($op == "kurang") $hasil = kurang($angka1, $angka2);
    elseif ($op == "kali") $hasil = kali($angka1, $angka2);
    elseif ($op == "bagi") $hasil = bagi($angka1, $angka2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input, select, button {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .hasil {
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #222;
            padding: 10px;
            border-radius: 8px;
            background: #f1f1f1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator PHP</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>
