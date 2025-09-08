<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    switch ($op) {
        case "tambah":
            $hasil = $angka1 + $angka2;
            break;
        case "kurang":
            $hasil = $angka1 - $angka2;
            break;
        case "kali":
            $hasil = $angka1 * $angka2;
            break;
        case "bagi":
            $hasil = $angka2 != 0 ? $angka1 / $angka2 : "Error: Tidak bisa dibagi 0";
            break;
        default:
            $hasil = "Operasi tidak valid";
    }
}
?>
<form method="post">
    <input type="number" name="angka1" required>
    <input type="number" name="angka2" required>
    <select name="operasi">
        <option value="tambah">Tambah</option>
        <option value="kurang">Kurang</option>
        <option value="kali">Kali</option>
        <option value="bagi">Bagi</option>
    </select>
    <button type="submit">Hitung</button>
</form>
<?php if(isset($hasil)) echo "Hasil: $hasil"; ?>


