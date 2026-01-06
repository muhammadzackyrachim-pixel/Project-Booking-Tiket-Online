<?php

$nama = "Pembeli Tiket";
$kode_tiket = "TKT-" . date('Ymd') . "-" . rand(1000,9999);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tiket Anda</title>
<style>
body {
    font-family: Poppins, sans-serif;
    background: #f4f5fa;
}
.ticket {
    max-width: 420px;
    margin: 2rem auto;
    padding: 1.5rem;
    background: #fff;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,.1);
}
.qr img {
    width: 180px;
    margin: 1rem 0;
}
.code {
    font-size: 1.2rem;
    font-weight: bold;
}
.status {
    color: green;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="ticket">
    <h2>TIKET TESYA FEST VOL 3</h2>

    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?= $kode_tiket ?>">

    <p class="code"><?= $kode_tiket ?></p>
    <p>Nama: <b><?= $nama ?></b></p>

    <p class="status">STATUS: VALID</p>
</div>

</body>
</html>
