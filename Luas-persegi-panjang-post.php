<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luas Persegi Panjang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        input[type="text"] {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        .hasil {
            margin-top: 15px;
            padding: 12px;
            background: #e9f7ef;
            border: 1px solid #28a745;
            border-radius: 8px;
            color: #155724;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Persegi Panjang</h2>
        <form method="POST">
            <input type="text" name="panjang" placeholder="Masukkan Panjang"><br>
            <input type="text" name="lebar" placeholder="Masukkan Lebar"><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['panjang']) && isset($_POST['lebar'])) {
                $panjang = floatval($_POST['panjang']);
                $lebar   = floatval($_POST['lebar']);

                if ($panjang > 0 && $lebar > 0) {
                    $luas = $panjang * $lebar;
                    echo "<div class='hasil'>Luas = " . htmlspecialchars($luas) . "</div>";
                } else {
                    echo "<div class='hasil' style='background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;'>Masukkan angka valid!</div>";
                }
            }
        }
        ?>
    </div>
</body>
</html>

echo "# Tugas6" >> README.md
git init
git add .
git commit -m "first commit"
git branch -M main
git remote add origin git@github.com:aliya100272/Tugas6.git
git push -u origin main