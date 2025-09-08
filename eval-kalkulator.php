<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Digital</title>
    <style>
        body {
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        .kalkulator {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            width: 320px;
        }

        .layar {
            width: 100%;
            height: 60px;
            background-color: #f1f1f1;
            border: none;
            font-size: 28px;
            text-align: right;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .tombol-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        button {
            padding: 20px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background-color: #e0e0e0;
        }

        .angka {
            background-color: #f8f9fa;
        }

        .operator {
            background-color: #4CAF50;
            color: white;
        }

        .operator:hover {
            background-color: #45a049;
        }

        .hitung {
            background-color: #007bff;
            color: white;
        }

        .hitung:hover {
            background-color: #0056b3;
        }

        .clear {
            background-color: #dc3545;
            color: white;
        }

        .clear:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="kalkulator">
    <input type="text" class="layar" id="layar" readonly>

    <div class="tombol-grid">
        <button class="angka">7</button>
        <button class="angka">8</button>
        <button class="angka">9</button>
        <button class="operator">/</button>

        <button class="angka">4</button>
        <button class="angka">5</button>
        <button class="angka">6</button>
        <button class="operator">*</button>

        <button class="angka">1</button>
        <button class="angka">2</button>
        <button class="angka">3</button>
        <button class="operator">-</button>

        <button class="angka">0</button>
        <button class="clear">C</button>
        <button class="hitung">=</button>
        <button class="operator">+</button>
    </div>
</div>

<script>
    const layar = document.getElementById('layar');
    const tombolAngka = document.querySelectorAll('.angka');
    const tombolOperator = document.querySelectorAll('.operator');
    const tombolClear = document.querySelector('.clear');
    const tombolHitung = document.querySelector('.hitung');

    tombolAngka.forEach(tombol => {
        tombol.addEventListener('click', () => {
            layar.value += tombol.textContent;
        });
    });

    tombolOperator.forEach(tombol => {
        tombol.addEventListener('click', () => {
            layar.value += ' ' + tombol.textContent + ' ';
        });
    });

    tombolClear.addEventListener('click', () => {
        layar.value = '';
    });

    tombolHitung.addEventListener('click', () => {
        try {
            const ekspresi = layar.value.replace(/×/g, '*').replace(/÷/g, '/');
            const hasil = eval(ekspresi);
            layar.value = hasil;
        } catch (e) {
            layar.value = 'Error';
        }
    });
</script>

</body>
</html>