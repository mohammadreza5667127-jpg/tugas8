<?php
// Definisi operasi dalam bentuk array fungsi anonim (arrow functions)
$operasi = [
    'tambah' => fn($a, $b) => $a + $b,
    'kurang' => fn($a, $b) => $a - $b,
    'kali'   => fn($a, $b) => $a * $b,
    'bagi'   => fn($a, $b) => $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0",
];

// Variabel awal
$hasil = null;
$angka1 = $angka2 = $op = '';

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op     = $_POST['operasi'];

    // Validasi agar input harus angka
    if (!is_numeric($angka1) || !is_numeric($angka2)) {
        $hasil = "Error: Input harus berupa angka!";
    } elseif (!array_key_exists($op, $operasi)) {
        $hasil = "Error: Operasi tidak valid!";
    } else {
        // Jalankan fungsi operasi sesuai pilihan
        $hasil = $operasi[$op]((float)$angka1, (float)$angka2);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .kalkulator {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            margin-top: 15px;
            background-color: #e9ecef;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            color: #333;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="kalkulator">
    <h2>Kalkulator Sederhana</h2>
    <form method="post">
        <input type="number" step="any" name="angka1" placeholder="Angka pertama" required value="<?= htmlspecialchars($angka1) ?>">
        <input type="number" step="any" name="angka2" placeholder="Angka kedua" required value="<?= htmlspecialchars($angka2) ?>">
        
        <select name="operasi" required>
            <option value="tambah" <?= $op === 'tambah' ? 'selected' : '' ?>>Tambah</option>
            <option value="kurang" <?= $op === 'kurang' ? 'selected' : '' ?>>Kurang</option>
            <option value="kali"   <?= $op === 'kali' ? 'selected' : '' ?>>Kali</option>
            <option value="bagi"   <?= $op === 'bagi' ? 'selected' : '' ?>>Bagi</option>
        </select>

        <button type="submit">Hitung</button>
    </form>

    <?php if ($hasil !== null): ?>
        <div class="hasil">Hasil: <?= htmlspecialchars($hasil) ?></div>
    <?php endif; ?>
</div>

</body>
</html>
