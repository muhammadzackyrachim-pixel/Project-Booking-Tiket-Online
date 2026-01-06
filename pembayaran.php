<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}


$nama          = $_POST['nama'][0] ?? '';
$email         = $_POST['email'][0] ?? '';
$wa            = $_POST['wa'][0] ?? '';
$nama_tiket    = $_POST['nama_tiket'] ?? '';
$harga         = (int) ($_POST['harga'] ?? 0);
$qty           = (int) ($_POST['qty'] ?? 0);


$total = $harga * $qty;


if (
    empty($nama) ||
    empty($email) ||
    empty($wa) ||
    empty($nama_tiket) ||
    $harga <= 0 ||
    $qty <= 0
) {
    echo "Data tidak lengkap. Silakan kembali dan isi dengan benar.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Tiket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: #f5f6fa;
            padding: 2rem;
        }
        .card {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,.1);
        }
        h2 {
            color: #0f053c;
            margin-bottom: 1rem;
        }
        p {
            margin: .4rem 0;
        }
        .total {
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 1rem;
        }
        .btn {
            display: block;
            margin-top: 1.5rem;
            background: #d38210;
            color: #fff;
            text-align: center;
            padding: .7rem;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Tiket Tesya Fest Vol 3</h2>

    <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>WhatsApp:</strong> <?= htmlspecialchars($wa) ?></p>

    <hr>

    <p><strong>Tiket:</strong> <?= htmlspecialchars($nama_tiket) ?></p>
    <p><strong>Harga:</strong> Rp <?= number_format($harga, 0, ',', '.') ?></p>
    <p><strong>Jumlah:</strong> <?= $qty ?></p>

    <p class="total">
        Total Bayar: Rp <?= number_format($total, 0, ',', '.') ?>
    </p>

    
    <a href="sukses.php" class="btn">Bayar Sekarang</a>
</div>

</body>
</html>
